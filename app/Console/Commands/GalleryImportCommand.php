<?php

namespace App\Console\Commands;

use App\Services\GalleryImportService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('gallery:import {path? : Relative folder or image file inside the configured gallery import root} {--dry-run : Preview the import without writing records or files} {--preview : Show detected albums and taxonomy without importing}')]
#[Description('Import gallery albums and photos from the private import directory.')]
class GalleryImportCommand extends Command
{
    public function handle(GalleryImportService $imports): int
    {
        $path = $this->argument('path');

        if ($this->option('preview')) {
            $inspection = $imports->inspect($path);
            $this->table(
                ['Album', 'Days', 'Categories', 'Photos'],
                collect($inspection['albums'])->map(fn (array $album): array => [
                    $album['title'],
                    implode(', ', $album['days']),
                    implode(', ', $album['categories']),
                    $album['photos'],
                ])->all()
            );

            return self::SUCCESS;
        }

        $result = $imports->import($path, (bool) $this->option('dry-run'));
        $this->info($result['dry_run'] ? 'Gallery import preview complete.' : 'Gallery import complete.');
        $this->table(['Metric', 'Count'], [
            ['Albums created', $result['albums_created']],
            ['Photos imported', $result['photos_imported']],
            ['Photos skipped', $result['photos_skipped']],
            ['Failures', count($result['failures'])],
            ['Variant batches', count($result['batches'])],
        ]);

        foreach ($result['failures'] as $failure) {
            $this->warn($failure['file'].' — '.$failure['error']);
        }

        return $result['failures'] === [] ? self::SUCCESS : self::FAILURE;
    }
}
