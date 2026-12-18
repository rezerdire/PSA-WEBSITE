<?php

namespace App\Console\Commands;

use App\Models\Member;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ProvisionMemberAccounts extends Command
{
    protected $signature = 'membership:provision-accounts {--execute : Create pending activation accounts}';

    protected $description = 'Provision member accounts for members with unique official email addresses';

    public function handle(ActivityLogService $activityLogs): int
    {
        $members = Member::query()->whereNotNull('official_email')->get(['id', 'member_id_no', 'first_name', 'middle_name', 'last_name', 'suffix', 'official_email']);
        $grouped = $members->groupBy(fn (Member $member): string => Str::lower(trim((string) $member->official_email)));
        $eligible = $grouped->filter(fn ($group): bool => $group->count() === 1 && filled($group->first()->official_email));
        $duplicateRows = $grouped->filter(fn ($group): bool => $group->count() > 1)->flatten(1)->count();
        $missing = Member::query()->where(function ($query): void {
            $query->whereNull('official_email')->orWhere('official_email', '');
        })->count();

        $this->info("Eligible unique emails: {$eligible->count()}");
        $this->warn("Skipped duplicate-email rows: {$duplicateRows}; missing-email members: {$missing}.");
        if (! $this->option('execute')) {
            $this->info('Dry run only. Re-run with --execute to create pending activation accounts.');

            return self::SUCCESS;
        }
        if (app()->environment('production')) {
            $this->error('Production account provisioning is disabled.');

            return self::FAILURE;
        }

        $created = 0;
        $skipped = 0;
        DB::transaction(function () use ($activityLogs, $eligible, &$created, &$skipped): void {
            $emails = $eligible->map(fn ($group): string => Str::lower(trim((string) $group->first()->official_email)))->values();
            $existing = User::query()->whereIn('email', $emails)->get()->keyBy(fn (User $user): string => Str::lower($user->email));
            $passwordHash = Hash::make(Str::random(64));
            $inserts = [];
            $now = now();

            foreach ($eligible as $group) {
                /** @var Member $member */
                $member = $group->first();
                $email = Str::lower(trim((string) $member->official_email));
                $user = $existing->get($email);
                if ($user && ($user->member_id !== null && $user->member_id !== $member->id || $user->hasVerifiedEmail())) {
                    $skipped++;

                    continue;
                }
                if ($user) {
                    $user->update([
                        'name' => $member->displayName(),
                        'member_id' => $member->id,
                        'account_status' => 'pending_activation',
                        'email_verified_at' => null,
                    ]);
                    $created++;

                    continue;
                }
                $inserts[] = [
                    'name' => $member->displayName(),
                    'email' => $email,
                    'password' => $passwordHash,
                    'member_id' => $member->id,
                    'account_status' => 'pending_activation',
                    'email_verified_at' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
            foreach (array_chunk($inserts, 500) as $chunk) {
                User::query()->insert($chunk);
            }
            $created += count($inserts);
            $activityLogs->record(
                null,
                'member.accounts_provisioned',
                'Member account provisioning completed.',
                metadata: ['item_count' => $created, 'reason' => 'skipped '.$skipped.' existing accounts'],
            );
        });

        $this->info("Created or prepared {$created} pending activation accounts; skipped {$skipped} existing accounts.");

        return self::SUCCESS;
    }
}
