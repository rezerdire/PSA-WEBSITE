<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;

class PruneActivityLogs extends Command
{
    protected $signature = 'activity:prune {--days= : Override the configured retention period}';

    protected $description = 'Delete activity logs older than the configured retention period';

    public function handle(): int
    {
        $days = max(1, (int) ($this->option('days') ?: config('activity.retention_days')));
        $deleted = ActivityLog::query()->where('created_at', '<', now()->subDays($days))->delete();
        $this->info("Deleted {$deleted} activity log(s) older than {$days} days.");

        return self::SUCCESS;
    }
}
