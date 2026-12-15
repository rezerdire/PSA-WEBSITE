<?php

namespace App\Services;

use App\Models\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Throwable;

class EventEditor
{
    public function save(Event $event, array $data): Event
    {
        Gate::authorize($event->exists ? 'update' : 'create', $event->exists ? $event : Event::class);
        $posters = app(EventPosterStorage::class);
        $videos = app(EventVideoStorage::class);
        $posterUpload = $data['poster_upload'] ?? null;
        $videoUpload = $data['video_upload'] ?? null;
        $videoPosterUpload = $data['video_poster_upload'] ?? null;
        unset($data['poster_upload'], $data['video_upload'], $data['video_poster_upload']);
        $data['title'] = trim($data['title']);
        $data['category'] = trim($data['category']);
        if (! $posterUpload && ! $event->poster_path) {
            $data['poster_alt'] = null;
        }
        if (! $videoUpload && ! $event->video_path) {
            $data['video_alt'] = null;
        }

        $oldPoster = [$event->poster_path, $event->poster_display_path];
        $oldVideo = [$event->video_path, $event->video_poster_path, $event->video_poster_display_path];
        $newPoster = null;
        $newVideo = null;

        if ($posterUpload) {
            try {
                $newPoster = $posters->store($posterUpload);
            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages(['data.poster_upload' => $exception->getMessage()]);
            }
        }

        if ($videoUpload) {
            try {
                $newVideo = $videos->store($videoUpload, $videoPosterUpload);
                $newVideo['video_alt'] = $data['video_alt'] ?? null;
                $newVideo['video_width'] = filled($data['video_width'] ?? null) ? (int) $data['video_width'] : $newVideo['video_width'];
                $newVideo['video_height'] = filled($data['video_height'] ?? null) ? (int) $data['video_height'] : $newVideo['video_height'];
            } catch (InvalidArgumentException $exception) {
                if ($newPoster) {
                    $posters->delete($newPoster['poster_path'], $newPoster['poster_display_path']);
                }
                throw ValidationException::withMessages(['data.video_upload' => $exception->getMessage()]);
            }
        }
        if (! $videoUpload && $videoPosterUpload && $event->video_path) {
            try {
                $poster = $posters->store($videoPosterUpload);
                $newVideo = [
                    'video_poster_path' => $poster['poster_path'],
                    'video_poster_display_path' => $poster['poster_display_path'],
                    'video_width' => $poster['poster_width'],
                    'video_height' => $poster['poster_height'],
                ];
            } catch (InvalidArgumentException $exception) {
                if ($newPoster) {
                    $posters->delete($newPoster['poster_path'], $newPoster['poster_display_path']);
                }
                throw ValidationException::withMessages(['data.video_poster_upload' => $exception->getMessage()]);
            }
        }

        try {
            $event->fill([...$data, ...($newPoster ? [
                'poster_path' => $newPoster['poster_path'],
                'poster_display_path' => $newPoster['poster_display_path'],
                'poster_width' => $newPoster['poster_width'],
                'poster_height' => $newPoster['poster_height'],
            ] : []), ...($newVideo ?? [])])->save();
        } catch (Throwable $exception) {
            if ($newPoster) {
                $posters->delete($newPoster['poster_path'], $newPoster['poster_display_path']);
            }
            if ($newVideo) {
                $videos->delete($newVideo['video_path'] ?? null, $newVideo['video_poster_path'] ?? null, $newVideo['video_poster_display_path'] ?? null);
            }
            throw $exception;
        }

        if ($newPoster) {
            $posters->delete(...$oldPoster);
        }
        if ($newVideo) {
            if (array_key_exists('video_path', $newVideo)) {
                $videos->delete(...$oldVideo);
            } else {
                $posters->delete($oldVideo[1], $oldVideo[2]);
            }
        }

        return $event;
    }

    public function delete(Event $event): bool
    {
        Gate::authorize('delete', $event);
        $event->delete();
        app(EventPosterStorage::class)->delete($event->poster_path, $event->poster_display_path);
        app(EventVideoStorage::class)->delete($event->video_path, $event->video_poster_path, $event->video_poster_display_path);

        return true;
    }
}
