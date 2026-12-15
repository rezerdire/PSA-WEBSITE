<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class AnnouncementImageStorage
{
    public function store(UploadedFile $upload): array
    {
        $contents = $upload->get();
        $info = @getimagesizefromstring($contents);
        $extension = match ($info['mime'] ?? null) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => throw new InvalidArgumentException('The announcement photo must be a valid JPEG, PNG or WebP image.'),
        };

        if (($info[0] * $info[1]) > 25000000) {
            throw new InvalidArgumentException('The announcement photo dimensions are too large.');
        }

        $image = @imagecreatefromstring($contents);

        if (! $image) {
            throw new InvalidArgumentException('The announcement photo could not be decoded.');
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
            throw new RuntimeException('The announcement photo preview could not be generated.');
        }

        $id = (string) Str::uuid();
        $original = "announcements/images/{$id}.{$extension}";
        $preview = "announcements/images/{$id}-display.webp";
        $disk = Storage::disk(config('filesystems.announcement_images_disk', 'public'));

        try {
            if (! $disk->put($original, $contents) || ! $disk->put($preview, $webp)) {
                throw new RuntimeException('The announcement photo could not be stored.');
            }
        } catch (\Throwable $exception) {
            $disk->delete([$original, $preview]);
            throw $exception;
        }

        return [
            'photo_path' => $original,
            'photo_display_path' => $preview,
            'photo_width' => $width,
            'photo_height' => $height,
        ];
    }

    public function delete(?string $original, ?string $display): void
    {
        Storage::disk(config('filesystems.announcement_images_disk', 'public'))->delete(array_values(array_filter([$original, $display])));
    }
}
