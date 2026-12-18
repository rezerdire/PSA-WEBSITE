<?php

namespace App\Console\Commands;

use App\Services\LegacyMemberPhotoService;
use Illuminate\Console\Command;
use Throwable;

class ExportLegacyMemberPhotos extends Command
{
    protected $signature = 'membership:export-legacy-photos {output : CSV output path using the mem_pics.csv contract}';

    protected $description = 'Export approved member photos as SSMS-compatible mem_pics.csv hex values';

    public function handle(LegacyMemberPhotoService $photos): int
    {
        try {
            $count = $photos->exportCsv($this->argument('output'));
        } catch (Throwable $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Exported {$count} approved member photo(s) to {$this->argument('output')}.");
        $this->line('The mem_pic column contains 0x-prefixed hexadecimal binary suitable for a controlled SSMS staging import.');

        return self::SUCCESS;
    }
}
