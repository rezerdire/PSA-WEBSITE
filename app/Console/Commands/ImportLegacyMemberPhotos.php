<?php

namespace App\Console\Commands;

use App\Models\Member;
use App\Services\LegacyMemberPhotoService;
use Illuminate\Console\Command;
use SplFileObject;

class ImportLegacyMemberPhotos extends Command
{
    protected $signature = 'membership:import-legacy-photos {file : Path to mem_pics.csv} {--execute : Normalize and store the photos; otherwise only scan the CSV} {--memory-limit=512M : PHP memory limit used while decoding legacy images}';

    protected $description = 'Normalize legacy mem_pics.csv photos into private web-ready member storage';

    public function handle(LegacyMemberPhotoService $photos): int
    {
        ini_set('memory_limit', (string) $this->option('memory-limit'));

        $filePath = $this->argument('file');
        if (! is_file($filePath)) {
            $this->error('The mem_pics.csv file does not exist.');

            return self::FAILURE;
        }
        if ($this->option('execute') && app()->environment('production')) {
            $this->error('Production photo imports are disabled. Use a local or staging environment.');

            return self::FAILURE;
        }

        $file = new SplFileObject($filePath);
        $file->setFlags(SplFileObject::READ_CSV | SplFileObject::SKIP_EMPTY | SplFileObject::DROP_NEW_LINE);
        $headers = $file->fgetcsv();
        $headers = array_map(fn ($header): string => ltrim(trim((string) $header), "\xEF\xBB\xBF"), $headers ?: []);
        if ($headers !== ['member_id_no', 'mem_pic']) {
            $this->error('Expected mem_pics.csv headers: member_id_no,mem_pic.');

            return self::FAILURE;
        }

        $scanned = 0;
        $imported = 0;
        $unmatched = 0;
        $skipped = 0;
        foreach ($file as $values) {
            if (! is_array($values) || $values === [null]) {
                continue;
            }
            $scanned++;
            $memberId = trim((string) ($values[0] ?? ''));
            $payload = trim((string) ($values[1] ?? ''));
            if ($memberId === '' || $payload === '') {
                $skipped++;

                continue;
            }

            $member = Member::query()->where('member_id_no', $memberId)->first();
            if (! $member) {
                $unmatched++;

                continue;
            }
            if (! $this->option('execute')) {
                continue;
            }

            if ($photos->import($member, $payload)) {
                $imported++;
            } else {
                $skipped++;
            }
        }

        $this->info("Scanned {$scanned} row(s); {$unmatched} unmatched member ID(s), {$skipped} skipped photo(s).");
        if (! $this->option('execute')) {
            $this->warn('Dry run only. Re-run with --execute to normalize and store the photos.');

            return self::SUCCESS;
        }

        $this->info("Imported {$imported} web-ready private photo(s).");

        return self::SUCCESS;
    }
}
