<?php

namespace App\Console\Commands;

use App\Services\LegacyCertificateAttemptImporter;
use Illuminate\Console\Command;
use Throwable;

class ImportLegacyCertificateAttempts extends Command
{
    protected $signature = 'convention:import-certificate-attempts {file : Path to the private legacy CSV file}';

    protected $description = 'Import legacy certificate attempts without changing attendee records';

    public function handle(LegacyCertificateAttemptImporter $importer): int
    {
        try {
            $summary = $importer->import($this->argument('file'));
        } catch (Throwable $exception) {
            $this->error('Import failed; no changes were saved. '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Imported {$summary['added']} legacy attempts; {$summary['unchanged']} already present; {$summary['skipped']} skipped.");

        return self::SUCCESS;
    }
}
