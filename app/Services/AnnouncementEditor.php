<?php

namespace App\Services;

use App\Models\Announcement;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Throwable;

class AnnouncementEditor
{
    public function save(Announcement $announcement, array $data): Announcement
    {
        Gate::authorize($announcement->exists ? 'update' : 'create', $announcement->exists ? $announcement : Announcement::class);
        $images = app(AnnouncementImageStorage::class);
        $upload = $data['photo_upload'] ?? null;
        unset($data['photo_upload']);
        $data['title'] = trim($data['title']);
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? $data['title'], $announcement);
        $data['body'] = trim($data['body']);
        $data['summary'] = filled($data['summary'] ?? null)
            ? trim($data['summary'])
            : Str::limit(Str::squish(strip_tags($data['body'])), 220);
        $data['category'] = trim($data['category'] ?? 'Society update');
        $data['priority'] = $data['priority'] ?? 'normal';
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);
        if (! $upload && ! $announcement->photo_path) {
            $data['photo_alt'] = null;
        }

        $old = [$announcement->photo_path, $announcement->photo_display_path];
        $new = null;

        if ($upload) {
            try {
                $new = $images->store($upload);
            } catch (InvalidArgumentException $exception) {
                throw ValidationException::withMessages(['data.photo_upload' => $exception->getMessage()]);
            }
        }

        try {
            $announcement->fill([...$data, ...($new ?? [])])->save();
        } catch (Throwable $exception) {
            if ($new) {
                $images->delete($new['photo_path'], $new['photo_display_path']);
            }
            throw $exception;
        }

        if ($new) {
            $images->delete(...$old);
        }

        return $announcement;
    }

    public function publish(Announcement $announcement): Announcement
    {
        Gate::authorize('update', $announcement);
        $announcement->forceFill([
            'status' => 'published',
            'published_at' => $announcement->published_at ?? now(),
        ])->save();

        return $announcement;
    }

    public function delete(Announcement $announcement): bool
    {
        Gate::authorize('delete', $announcement);
        $paths = [$announcement->photo_path, $announcement->photo_display_path];
        $announcement->delete();
        app(AnnouncementImageStorage::class)->delete(...$paths);

        return true;
    }

    private function uniqueSlug(string $value, Announcement $announcement): string
    {
        $base = Str::slug($value) ?: 'announcement';
        $slug = $base;
        $suffix = 2;

        while (Announcement::query()->where('slug', $slug)->whereKeyNot($announcement->getKey())->exists()) {
            $slug = "{$base}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
