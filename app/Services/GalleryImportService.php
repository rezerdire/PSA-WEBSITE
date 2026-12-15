<?php

namespace App\Services;

use App\Jobs\GenerateGalleryPhotoVariants;
use App\Models\GalleryAlbum;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use SplFileInfo;
use Throwable;

class GalleryImportService
{
    public function __construct(private GalleryPhotoUploadService $uploads) {}

    public function inspect(?string $relativePath = null): array
    {
        $root = $this->sourceRoot($relativePath);
        $mappingRoot = $this->mappingRoot();
        $albums = [];

        foreach ($this->sourceFiles($root) as $file) {
            if (! $this->isSupported($file) || ! $this->isInsideRoot($root, $file->getRealPath())) {
                continue;
            }

            $mapping = $this->mapFile($mappingRoot, $file);
            $albums[$mapping['album_slug']]['title'] = $mapping['album_title'];
            $albums[$mapping['album_slug']]['days'][$mapping['day_slug'] ?? ''] = $mapping['day_name'];
            $albums[$mapping['album_slug']]['categories'][$mapping['category_slug'] ?? ''] = $mapping['category_name'];
            $albums[$mapping['album_slug']]['photos'] = ($albums[$mapping['album_slug']]['photos'] ?? 0) + 1;
        }

        return [
            'root' => $root,
            'albums' => array_values(array_map(function (array $album): array {
                $album['days'] = array_values(array_filter($album['days'], filled(...)));
                $album['categories'] = array_values(array_filter($album['categories'], filled(...)));

                return $album;
            }, $albums)),
        ];
    }

    public function import(?string $relativePath = null, bool $dryRun = false): array
    {
        $root = $this->sourceRoot($relativePath);
        $mappingRoot = $this->mappingRoot();
        $filesByAlbum = [];

        foreach ($this->sourceFiles($root) as $file) {
            if (! $this->isSupported($file) || ! $this->isInsideRoot($root, $file->getRealPath())) {
                continue;
            }

            $mapping = $this->mapFile($mappingRoot, $file);
            $filesByAlbum[$mapping['album_slug']][] = [$file, $mapping];
        }

        $result = [
            'dry_run' => $dryRun,
            'albums_created' => 0,
            'photos_imported' => 0,
            'photos_skipped' => 0,
            'files_skipped' => 0,
            'failures' => [],
            'batches' => [],
        ];
        $jobs = [];

        foreach ($filesByAlbum as $albumFiles) {
            /** @var SplFileInfo $firstFile */
            [$firstFile, $albumMapping] = $albumFiles[0];
            $album = $dryRun
                ? GalleryAlbum::query()->where('slug', $albumMapping['album_slug'])->first()
                : GalleryAlbum::query()->firstOrCreate(
                    ['slug' => $albumMapping['album_slug']],
                    [
                        'title' => $albumMapping['album_title'],
                        'year' => $albumMapping['year'],
                        'status' => 'draft',
                        'sort_order' => 0,
                    ]
                );

            $albumYear = $albumMapping['year'];

            if (! $albumYear && preg_match('/\b(20\d{2})\b/', $album->title, $matches)) {
                $albumYear = (int) $matches[1];
            }

            if (! $dryRun && $albumYear && ! $album->year) {
                $album->update(['year' => $albumYear]);
            }

            if (! $dryRun && $album->wasRecentlyCreated) {
                $result['albums_created']++;
            }
            $existingPhotos = $album
                ? $album->photos()->get(['id', 'checksum', 'display_path', 'thumbnail_path'])->keyBy('checksum')
                : collect();
            $seenChecksums = $existingPhotos->keys()->all();

            foreach ($albumFiles as [$file, $mapping]) {
                $contents = @file_get_contents($file->getPathname());

                if ($contents === false) {
                    $result['failures'][] = ['file' => $file->getPathname(), 'error' => 'The file could not be read.'];

                    continue;
                }

                $checksum = hash('sha256', $contents);

                $existingPhoto = $existingPhotos->get($checksum);

                if ($existingPhoto || in_array($checksum, $seenChecksums, true)) {
                    $result['photos_skipped']++;

                    if (! $dryRun && $existingPhoto && (! $existingPhoto->display_path || ! $existingPhoto->thumbnail_path)) {
                        $jobs[] = new GenerateGalleryPhotoVariants($existingPhoto->id);
                    }

                    continue;
                }

                if ($dryRun) {
                    $result['photos_imported']++;
                    $seenChecksums[] = $checksum;

                    continue;
                }

                try {
                    $photo = $this->uploads->storeContents(
                        $album,
                        $contents,
                        $file->getFilename(),
                        $mapping['day_name'],
                        $mapping['category_name'],
                        false,
                        now()->toDateTimeString(),
                    );
                    $jobs[] = new GenerateGalleryPhotoVariants($photo->id);
                    $existingPhotos->put($checksum, $photo);
                    $seenChecksums[] = $checksum;
                    $result['photos_imported']++;
                } catch (Throwable $exception) {
                    $result['failures'][] = ['file' => $file->getPathname(), 'error' => $exception->getMessage()];
                }
            }
        }

        if (! $dryRun && $jobs !== []) {
            $batch = Bus::batch($jobs)->name('Gallery photo variants')->allowFailures()->dispatch();
            $result['batches'][] = $batch->id;
        }

        return $result;
    }

    private function sourceRoot(?string $relativePath): string
    {
        $configuredRoot = trim(str_replace('\\', '/', config('gallery.import_path', 'gallery-import')), '/');
        $relativePath ??= $configuredRoot;
        $relativePath = trim(str_replace('\\', '/', $relativePath), '/');

        if ($relativePath === '' || Str::startsWith($relativePath, ['/', '\\']) || Str::contains($relativePath, ['../', '/..', '..\\'])) {
            throw new InvalidArgumentException('Gallery import paths must stay inside the configured import directory.');
        }

        $disk = Storage::disk(config('gallery.import_disk', 'local'));
        $base = $this->mappingRoot();
        $targetPath = $relativePath === $configuredRoot || Str::startsWith($relativePath, $configuredRoot.'/')
            ? $relativePath
            : $configuredRoot.'/'.$relativePath;
        $root = realpath($disk->path($targetPath));
        $insideBase = $base && $root && ($root === $base || Str::startsWith($root, $base.DIRECTORY_SEPARATOR));

        if (! $base || ! $root || (! is_dir($root) && ! is_file($root)) || ! $insideBase) {
            throw new InvalidArgumentException('The gallery import path does not exist or is outside the allowed root.');
        }

        return $root;
    }

    private function mappingRoot(): string
    {
        $disk = Storage::disk(config('gallery.import_disk', 'local'));
        $base = realpath($disk->path(config('gallery.import_path', 'gallery-import')));

        if (! $base || ! is_dir($base)) {
            throw new InvalidArgumentException('The gallery import directory does not exist.');
        }

        return $base;

    }

    /**
     * @return array<int, SplFileInfo>
     */
    private function sourceFiles(string $root): array
    {
        return is_file($root) ? [new SplFileInfo($root)] : File::allFiles($root);
    }

    private function isInsideRoot(string $root, false|string|null $path): bool
    {
        return $path !== false && $path !== null && ($path === $root || Str::startsWith($path, $root.DIRECTORY_SEPARATOR));
    }

    private function isSupported(SplFileInfo $file): bool
    {
        return in_array(Str::lower($file->getExtension()), config('gallery.allowed_extensions', []), true);
    }

    /**
     * @return array{album_title: string, album_slug: string, year: ?int, day_name: ?string, day_slug: ?string, category_name: ?string, category_slug: ?string}
     */
    private function mapFile(string $root, SplFileInfo $file): array
    {
        $relative = trim(str_replace('\\', '/', Str::after($file->getPathname(), rtrim($root, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)), '/');
        $parts = explode('/', $relative);
        array_pop($parts);
        $albumTitle = $parts[0] ?? basename($root);
        $levels = array_values(array_slice($parts, 1));
        $dayName = null;
        $categoryName = null;

        foreach ($levels as $level) {
            if (! $dayName && preg_match('/^(day|event[-_ ]day)\s*[-_ ]?\d+/i', $level)) {
                $dayName = $level;

                continue;
            }

            if (! $categoryName) {
                $categoryName = $level;
            }
        }

        if (! $dayName && count($levels) >= 2) {
            $dayName = $levels[0];
            $categoryName = $levels[1];
        }

        return [
            'album_title' => Str::of($albumTitle)->replace(['-', '_'], ' ')->squish()->title()->toString(),
            'album_slug' => Str::slug($albumTitle),
            'year' => preg_match('/\b(20\d{2})\b/', $albumTitle, $matches) ? (int) $matches[1] : null,
            'day_name' => $dayName ? Str::of($dayName)->replace(['-', '_'], ' ')->squish()->title()->toString() : null,
            'day_slug' => $dayName ? Str::slug($dayName) : null,
            'category_name' => $categoryName ? Str::of($categoryName)->replace(['-', '_'], ' ')->squish()->title()->toString() : null,
            'category_slug' => $categoryName ? Str::slug($categoryName) : null,
        ];
    }
}
