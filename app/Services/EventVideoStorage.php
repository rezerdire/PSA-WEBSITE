<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use RuntimeException;
use Throwable;

class EventVideoStorage
{
    public function __construct(private readonly EventPosterStorage $posters) {}

    /**
     * @return array{video_path: string, video_poster_path: ?string, video_poster_display_path: ?string, video_alt: ?string, video_width: int, video_height: int}
     */
    public function store(UploadedFile $video, ?UploadedFile $poster = null): array
    {
        $extension = match ($video->getMimeType()) {
            'video/mp4' => 'mp4',
            'video/webm' => 'webm',
            'video/quicktime' => 'mov',
            default => throw new InvalidArgumentException('The event video must be an MP4, WebM or MOV file.'),
        };

        $id = (string) Str::uuid();
        $videoPath = "events/videos/{$id}.{$extension}";
        $disk = Storage::disk(config('filesystems.event_videos_disk', 'public'));
        $posterData = null;

        try {
            if (! $disk->putFileAs('events/videos', $video, "{$id}.{$extension}")) {
                throw new RuntimeException('The event video could not be stored.');
            }

            if ($poster) {
                $posterData = $this->posters->store($poster);
            }
        } catch (Throwable $exception) {
            $disk->delete($videoPath);

            if ($posterData) {
                $this->posters->delete($posterData['poster_path'], $posterData['poster_display_path']);
            }

            throw $exception;
        }

        return [
            'video_path' => $videoPath,
            'video_poster_path' => $posterData['poster_path'] ?? null,
            'video_poster_display_path' => $posterData['poster_display_path'] ?? null,
            'video_alt' => null,
            'video_width' => $posterData['poster_width'] ?? 16,
            'video_height' => $posterData['poster_height'] ?? 9,
        ];
    }

    public function delete(?string $videoPath, ?string $posterPath, ?string $posterDisplayPath): void
    {
        Storage::disk(config('filesystems.event_videos_disk', 'public'))->delete(array_values(array_filter([$videoPath])));
        $this->posters->delete($posterPath, $posterDisplayPath);
    }
}
