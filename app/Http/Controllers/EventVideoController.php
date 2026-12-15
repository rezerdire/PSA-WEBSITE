<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventVideoController extends Controller
{
    public function __invoke(Request $request, Event $event, string $variant): StreamedResponse
    {
        abort_unless($event->status === 'published' || $request->user() !== null, 404);

        $path = match ($variant) {
            'video' => $event->video_path,
            'poster' => $event->video_poster_display_path ?: $event->video_poster_path,
            default => null,
        };

        abort_unless($path, 404);
        $disk = Storage::disk($variant === 'video'
            ? config('filesystems.event_videos_disk', 'public')
            : config('filesystems.event_posters_disk', 'public'));
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, [
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
