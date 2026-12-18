<?php

namespace App\Services;

use App\Models\Member;
use App\Models\MemberPhoto;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class LegacyMemberPhotoService
{
    private const CANVAS_SIZE = 512;

    private const JPEG_QUALITY = 85;

    /**
     * Decode a legacy mem_pic value, normalize it for the web, and store the private approved photo.
     */
    public function import(Member $member, string $payload): ?MemberPhoto
    {
        $contents = $this->decodePayload($payload);
        if ($contents === null) {
            return null;
        }

        $normalized = $this->normalizeImage($contents);
        if ($normalized === null) {
            return null;
        }

        $path = 'member-photos/'.$member->id.'/legacy.jpg';
        Storage::disk('local')->put($path, $normalized['contents']);

        return MemberPhoto::query()->updateOrCreate(
            ['member_id' => $member->id, 'path' => $path],
            [
                'disk' => 'local',
                'original_name' => 'legacy-'.$member->member_id_no.'.jpg',
                'mime_type' => 'image/jpeg',
                'size' => strlen($normalized['contents']),
                'width' => $normalized['width'],
                'height' => $normalized['height'],
                'approved_at' => now(),
            ],
        );
    }

    /**
     * Export approved private photos using the legacy mem_pics.csv contract expected by SSMS.
     *
     * @return int number of exported rows
     */
    public function exportCsv(string $outputPath): int
    {
        $directory = dirname($outputPath);
        if (! is_dir($directory) && ! mkdir($directory, 0775, true) && ! is_dir($directory)) {
            throw new RuntimeException('Unable to create the photo export directory.');
        }

        $handle = fopen($outputPath, 'wb');
        if ($handle === false) {
            throw new RuntimeException('Unable to open the photo export file.');
        }

        fputcsv($handle, ['member_id_no', 'mem_pic'], escape: '');
        $count = 0;

        MemberPhoto::query()
            ->with('member')
            ->whereNotNull('approved_at')
            ->orderBy('id')
            ->chunkById(100, function ($photos) use ($handle, &$count): void {
                foreach ($photos as $photo) {
                    $member = $photo->member;
                    if (! $member || ! Storage::disk($photo->disk)->exists($photo->path)) {
                        continue;
                    }

                    $contents = Storage::disk($photo->disk)->get($photo->path);
                    $normalized = $this->normalizeImage($contents);
                    if ($normalized === null) {
                        continue;
                    }

                    fputcsv($handle, [$member->member_id_no, '0x'.strtoupper(bin2hex($normalized['contents']))], escape: '');
                    $count++;
                }
            });

        fclose($handle);

        return $count;
    }

    /** @param array<string, float|int> $crop */
    /** @return array{contents: string, width: int, height: int}|null */
    public function normalizeImage(string $contents, array $crop = []): ?array
    {
        $info = @getimagesizefromstring($contents);
        if (! $info || ! in_array($info['mime'] ?? null, ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        if (($info[0] * $info[1]) > 25000000 || ! $this->hasDecodingMemory($info[0], $info[1])) {
            return null;
        }

        $source = @imagecreatefromstring($contents);
        if ($source === false) {
            return null;
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $canvas = imagecreatetruecolor(self::CANVAS_SIZE, self::CANVAS_SIZE);
        $background = imagecolorallocate($canvas, 245, 248, 252);
        imagefill($canvas, 0, 0, $background);

        if ($crop !== []) {
            $zoom = max(1, min(3, (float) ($crop['zoom'] ?? 1)));
            $cropSize = min($sourceWidth, $sourceHeight) / $zoom;
            $maxSourceX = max(0, $sourceWidth - $cropSize);
            $maxSourceY = max(0, $sourceHeight - $cropSize);
            $sourceX = max(0, min($maxSourceX, ((float) ($crop['x'] ?? 50) / 100) * $maxSourceX));
            $sourceY = max(0, min($maxSourceY, ((float) ($crop['y'] ?? 25) / 100) * $maxSourceY));

            imagecopyresampled($canvas, $source, 0, 0, (int) round($sourceX), (int) round($sourceY), self::CANVAS_SIZE, self::CANVAS_SIZE, (int) round($cropSize), (int) round($cropSize));
        } else {
            $scale = min(1, self::CANVAS_SIZE / max($sourceWidth, $sourceHeight));
            $contentWidth = max(1, (int) round($sourceWidth * $scale));
            $contentHeight = max(1, (int) round($sourceHeight * $scale));
            $offsetX = (int) floor((self::CANVAS_SIZE - $contentWidth) / 2);
            imagecopyresampled($canvas, $source, $offsetX, 0, 0, 0, $contentWidth, $contentHeight, $sourceWidth, $sourceHeight);
        }

        ob_start();
        $encoded = imagejpeg($canvas, null, self::JPEG_QUALITY);
        $normalizedContents = ob_get_clean();
        imagedestroy($source);
        imagedestroy($canvas);

        if (! $encoded || ! is_string($normalizedContents) || $normalizedContents === '') {
            return null;
        }

        return ['contents' => $normalizedContents, 'width' => self::CANVAS_SIZE, 'height' => self::CANVAS_SIZE];
    }

    private function hasDecodingMemory(int $width, int $height): bool
    {
        $limit = $this->memoryLimitBytes(ini_get('memory_limit'));
        if ($limit === -1) {
            return true;
        }

        $estimatedBytes = ($width * $height * 8) + (16 * 1024 * 1024);

        return memory_get_usage(false) + $estimatedBytes < ($limit * 0.9);
    }

    private function memoryLimitBytes(string|false $value): int
    {
        if ($value === false || $value === '-1') {
            return -1;
        }

        $value = trim($value);
        $unit = strtolower(substr($value, -1));
        $number = (float) $value;

        return (int) match ($unit) {
            'g' => $number * 1024 * 1024 * 1024,
            'm' => $number * 1024 * 1024,
            'k' => $number * 1024,
            default => $number,
        };
    }

    private function decodePayload(string $payload): ?string
    {
        $payload = trim($payload);
        if ($payload === '' || strtoupper($payload) === 'NULL') {
            return null;
        }

        if (Str::startsWith(strtolower($payload), '0x')) {
            $hex = substr($payload, 2);
            if ($hex === '' || strlen($hex) % 2 !== 0 || ! ctype_xdigit($hex)) {
                return null;
            }

            $decoded = hex2bin($hex);

            return $decoded === false ? null : $decoded;
        }

        $decoded = base64_decode($payload, true);

        return $decoded === false ? null : $decoded;
    }
}
