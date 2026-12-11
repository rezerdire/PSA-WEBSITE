<?php

namespace App\Console\Commands;

use App\Services\ConventionAttendeeImporter;
use Illuminate\Console\Command;
use Throwable;

class ImportConventionAttendees extends Command
{
    protected $signature = 'convention:import-attendees {file : Path to a legacy CSV file} {--type=auto : auto, member, or nonmember} {--skip-incomplete : Skip rows missing a first or last name}';

    protected $description = 'Import or update convention attendees from a legacy CSV file';

    public function handle(): int
    {
        try {
            $summary = app(ConventionAttendeeImporter::class)->import(
                $this->argument('file'),
                $this->option('type'),
                (bool) $this->option('skip-incomplete'),
            );
        } catch (Throwable $exception) {
            $this->error('Import failed; no changes were saved. '.$exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Imported {$summary['count']} attendee records.");

        if ($summary['skipped'] > 0) {
            $this->warn("Skipped {$summary['skipped']} rows with missing names.");
        }
        if ($summary['missing_id'] > 0) {
            $this->warn("Skipped {$summary['missing_id']} rows without a PSA ID.");
        }

        if ($summary['incomplete'] > 0) {
            $this->warn("Imported {$summary['incomplete']} rows with missing names; update them before issuing certificates.");
        }

        return self::SUCCESS;
    }
}
