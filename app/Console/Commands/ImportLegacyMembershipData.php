<?php

namespace App\Console\Commands;

use App\Models\Chapter;
use App\Models\Hospital;
use App\Models\Member;
use App\Models\MembershipType;
use App\Services\LegacyMemberPhotoService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportLegacyMembershipData extends Command
{
    public function __construct(private readonly LegacyMemberPhotoService $legacyPhotos)
    {
        parent::__construct();
    }

    protected $signature = 'membership:import-legacy {path : Directory containing chapters.csv, members.csv, hospitals.csv and mem_pics.csv} {--execute : Apply the import; otherwise only validate and report}';

    protected $description = 'Validate or import the approved legacy membership CSV export into MySQL';

    public function handle(): int
    {
        $path = rtrim($this->argument('path'), DIRECTORY_SEPARATOR);
        if (! is_dir($path)) {
            $this->error('The source directory does not exist.');

            return self::FAILURE;
        }
        if ($this->option('execute') && app()->environment('production')) {
            $this->error('Production imports are disabled. Use an approved local or staging environment.');

            return self::FAILURE;
        }

        foreach (['chapters.csv', 'members.csv', 'hospitals.csv', 'mem_pics.csv'] as $file) {
            if (! is_file($path.DIRECTORY_SEPARATOR.$file)) {
                $this->error("Missing {$file}.");

                return self::FAILURE;
            }
        }

        $chapters = $this->rows($path.DIRECTORY_SEPARATOR.'chapters.csv');
        $members = $this->rows($path.DIRECTORY_SEPARATOR.'members.csv');
        $hospitals = $this->rows($path.DIRECTORY_SEPARATOR.'hospitals.csv');
        $photos = $this->rows($path.DIRECTORY_SEPARATOR.'mem_pics.csv');
        $this->info('Validated source files and required filenames.');
        $this->warn('Hospital rows are imported as a reference catalog only; no member affiliations are inferred.');

        if (! $this->option('execute')) {
            $this->info('Dry run only. No database or storage changes were made. Re-run with --execute after review.');

            return self::SUCCESS;
        }

        DB::transaction(function () use ($chapters, $members, $hospitals, $photos): void {
            foreach ($chapters['rows'] as $row) {
                Chapter::query()->updateOrCreate(
                    ['legacy_key' => $this->value($row, 'psa_chapter_code')],
                    ['name' => $this->value($row, 'psa_chapter_desc') ?: $this->value($row, 'psa_chapter_code')],
                );
            }
            foreach ($hospitals['rows'] as $row) {
                $name = $this->value($row, 'hosp_name');
                $address = $this->value($row, 'hosp_add');
                if (! $name) {
                    continue;
                }
                Hospital::query()->updateOrCreate(
                    ['legacy_key' => 'legacy:'.sha1($name.'|'.$address)],
                    ['name' => $name, 'address' => $address],
                );
            }
            foreach ($members['rows'] as $row) {
                $memberId = $this->value($row, 'member_id_no');
                if (! $memberId) {
                    continue;
                }
                $chapterCode = $this->value($row, 'psa_chapter_code');
                $typeCode = $this->value($row, 'psa_mem_type');
                $chapter = $chapterCode ? Chapter::query()->where('legacy_key', $chapterCode)->first() : null;
                $type = $typeCode ? MembershipType::query()->updateOrCreate(['legacy_key' => $typeCode], ['name' => $typeCode]) : null;
                Member::query()->updateOrCreate(
                    ['member_id_no' => $memberId],
                    [
                        'first_name' => $this->value($row, 'mem_first_name') ?: 'Unknown',
                        'middle_name' => $this->value($row, 'mem_middle_name'),
                        'last_name' => $this->value($row, 'mem_last_name') ?: 'Unknown',
                        'gender' => $this->value($row, 'mem_gender'),
                        'official_email' => $this->value($row, 'mem_email_address'),
                        'mobile' => $this->value($row, 'mem_mobile_no1'),
                        'address_line_1' => $this->value($row, 'mem_home_address'),
                        'prc_license_no' => $this->value($row, 'mem_prc_no'),
                        'chapter_id' => $chapter?->id,
                        'membership_type_id' => $type?->id,
                        'membership_status' => $this->value($row, 'mem_stat'),
                        'source_synced_at' => now(),
                    ],
                );
            }
            foreach ($photos['rows'] as $row) {
                $this->importPhoto($row);
            }
        });

        $this->info('Legacy membership import applied to the configured non-production MySQL database.');

        return self::SUCCESS;
    }

    /** @return array{count: int, rows: \Generator} */
    private function rows(string $path): array
    {
        $file = new \SplFileObject($path);
        $file->setFlags(\SplFileObject::READ_CSV | \SplFileObject::SKIP_EMPTY | \SplFileObject::DROP_NEW_LINE);
        $headers = null;
        $rows = (function () use ($file, &$headers): \Generator {
            foreach ($file as $values) {
                if (! is_array($values) || $values === [null]) {
                    continue;
                }
                if ($headers === null) {
                    $headers = array_map(fn ($header): string => ltrim(trim((string) $header), "\xEF\xBB\xBF"), $values);

                    continue;
                }
                $row = [];
                foreach ($headers as $index => $header) {
                    $row[$header] = $values[$index] ?? null;
                }
                yield $row;
            }
        })();

        return ['count' => 0, 'rows' => $rows];
    }

    /** @param array<string, mixed> $row */
    private function value(array $row, string $key): ?string
    {
        $value = $row[$key] ?? null;

        return $value === null ? null : (trim((string) $value) ?: null);
    }

    /** @param array<string, mixed> $row */
    private function importPhoto(array $row): void
    {
        $memberId = $this->value($row, 'member_id_no');
        $payload = $this->value($row, 'mem_pic');
        if (! $memberId || ! $payload) {
            return;
        }
        $member = Member::query()->where('member_id_no', $memberId)->first();
        if (! $member) {
            return;
        }
        $this->legacyPhotos->import($member, $payload);
    }
}
