<?php

namespace App\Services;

use App\Models\GalleryPhoto;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class GalleryPhotoVariantService
{
    public function generate(GalleryPhoto $photo): void
    {
        @ini_set('memory_limit', (string) config('gallery.variant_memory_limit', '512M'));
        $disk = Storage::disk(config('gallery.disk', 'public'));
        $sourcePath = method_exists($disk, 'path') ? $disk->path($photo->original_path) : null;
        $contents = null;
        $imageInfo = $sourcePath && is_file($sourcePath)
            ? @getimagesize($sourcePath)
            : null;

        if (! $imageInfo) {
            $contents = $disk->get($photo->original_path);
            $imageInfo = @getimagesizefromstring($contents);
        }

        $image = $sourcePath && is_file($sourcePath)
            ? $this->createImageFromPath($sourcePath, $imageInfo['mime'] ?? '')
            : @imagecreatefromstring($contents);

        if (! $imageInfo || ! $image) {
            throw new RuntimeException('The gallery photo could not be decoded.');
        }

        $albumSlug = $photo->album()->value('slug') ?: 'album';
        $basePath = trim(config('gallery.variants_path', 'gallery/variants'), '/').'/'.$albumSlug;
        $displayPath = "{$basePath}/{$photo->id}-display.webp";
        $thumbnailPath = "{$basePath}/{$photo->id}-thumbnail.webp";

        try {
            $this->writeVariant($image, imagesx($image), imagesy($image), (int) config('gallery.display_width', 1600), $displayPath, $disk);
            $this->writeVariant($image, imagesx($image), imagesy($image), (int) config('gallery.thumbnail_width', 480), $thumbnailPath, $disk);
        } finally {
            imagedestroy($image);
        }

        $photo->forceFill([
            'display_path' => $displayPath,
            'thumbnail_path' => $thumbnailPath,
            'width' => $imageInfo[0],
            'height' => $imageInfo[1],
        ])->saveQuietly();
    }

    private function createImageFromPath(string $path, string $mime): \GdImage|false
    {
        return match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => @imagecreatefromwebp($path),
            default => false,
        };
    }

    private function writeVariant(
        \GdImage $source,
        int $sourceWidth,
        int $sourceHeight,
        int $maxWidth,
        string $path,
        Filesystem $disk
    ): void {
        $scale = min(1, $maxWidth / max($sourceWidth, $sourceHeight));
        $width = max(1, (int) round($sourceWidth * $scale));
        $height = max(1, (int) round($sourceHeight * $scale));
        $variant = imagecreatetruecolor($width, $height);
        $temporaryPath = tempnam(sys_get_temp_dir(), 'gallery-variant-');

        if ($temporaryPath === false) {
            throw new RuntimeException('A temporary file for the gallery variant could not be created.');
        }

        imagealphablending($variant, false);
        imagesavealpha($variant, true);
        imagecopyresampled($variant, $source, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);

        try {
            if (! imagewebp($variant, $temporaryPath, 85)) {
                throw new RuntimeException("The gallery variant [{$path}] could not be encoded.");
            }

            $stream = fopen($temporaryPath, 'rb');

            if ($stream === false || ! $disk->put($path, $stream)) {
                throw new RuntimeException("The gallery variant [{$path}] could not be stored.");
            }

            if (is_resource($stream)) {
                fclose($stream);
            }
        } finally {
            imagedestroy($variant);
            @unlink($temporaryPath);
        }
    }
}
