<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class EventPosterStorage
{
    public function store(TemporaryUploadedFile $upload): array
    {
        $contents = $upload->get();
        $info = @getimagesizefromstring($contents);
        $extension = match ($info['mime'] ?? null) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new InvalidArgumentException('The poster must be a valid JPEG, PNG or WebP image.'),
        };
        if ($info[0] * $info[1] > 25000000) {
            throw new InvalidArgumentException('The poster dimensions are too large.');
        }
        $image = @imagecreatefromstring($contents);
        if (! $image) {
            throw new InvalidArgumentException('The poster could not be decoded.');
        }

        if ($extension === 'jpg' && function_exists('exif_read_data')) {
            $temporary = tmpfile();
            fwrite($temporary, $contents);
            $metadata = @exif_read_data(stream_get_meta_data($temporary)['uri']);
            fclose($temporary);
            $orientation = $metadata['Orientation'] ?? 1;
            if (in_array($orientation, [2, 4, 5, 7], true)) {
                imageflip($image, IMG_FLIP_HORIZONTAL);
            }
            $rotation = match ($orientation) {
                3, 4 => 180, 6, 7 => -90, 5, 8 => 90, default => 0
            };
            if ($rotation) {
                $rotated = imagerotate($image, $rotation, 0);
                imagedestroy($image);
                $image = $rotated;
            }
        }

        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(1, 1600 / max($width, $height));
        $displayWidth = max(1, (int) round($width * $scale));
        $displayHeight = max(1, (int) round($height * $scale));
        $display = imagecreatetruecolor($displayWidth, $displayHeight);
        imagealphablending($display, false);
        imagesavealpha($display, true);
        imagecopyresampled($display, $image, 0, 0, 0, 0, $displayWidth, $displayHeight, $width, $height);
        ob_start();
        $encoded = imagewebp($display, null, 85);
        $webp = ob_get_clean();
        imagedestroy($display);
        imagedestroy($image);
        if (! $encoded || $webp === false) {
            throw new RuntimeException('The poster preview could not be generated.');
        }

        $id = (string) Str::uuid();
        $original = "events/posters/{$id}.{$extension}";
        $preview = "events/posters/{$id}-display.webp";
        $disk = Storage::disk(config('filesystems.event_posters_disk'));
        try {
            if (! $disk->put($original, $contents) || ! $disk->put($preview, $webp)) {
                throw new RuntimeException('The poster could not be stored.');
            }
        } catch (\Throwable $exception) {
            $disk->delete([$original, $preview]);
            throw $exception;
        }

        return ['poster_path' => $original, 'poster_display_path' => $preview, 'poster_width' => $width, 'poster_height' => $height];
    }

    public function delete(?string $original, ?string $display): void
    {
        $paths = array_values(array_filter([$original, $display]));
        if ($paths !== []) {
            Storage::disk(config('filesystems.event_posters_disk'))->delete($paths);
        }
    }
}
