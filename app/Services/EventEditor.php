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
        $upload = $data['poster_upload'] ?? null;
        unset($data['poster_upload']);
        $data['title'] = trim($data['title']);
        $data['category'] = trim($data['category']);
        if (! $upload && ! $event->poster_path) {
            $data['poster_alt'] = null;
        }
        $old = [$event->poster_path, $event->poster_display_path];
        $new = null;
        if ($upload) {
            try {
                $new = $posters->store($upload);
            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages(['data.poster_upload' => $exception->getMessage()]);
            }
        }
        try {
            $event->fill([...$data, ...($new ?? [])])->save();
        } catch (Throwable $exception) {
            if ($new) {
                $posters->delete($new['poster_path'], $new['poster_display_path']);
            }
            throw $exception;
        }
        if ($new) {
            $posters->delete(...$old);
        }

        return $event;
    }

    public function delete(Event $event): bool
    {
        Gate::authorize('delete', $event);
        $paths = [$event->poster_path, $event->poster_display_path];
        $event->delete();
        app(EventPosterStorage::class)->delete(...$paths);

        return true;
    }
}
