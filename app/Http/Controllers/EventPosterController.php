<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventPosterController extends Controller
{
    public function __invoke(Request $request, Event $event, string $variant): StreamedResponse
    {
        abort_unless($event->status === 'published' || $request->user()?->is_admin, 404);
        $path = match ($variant) {
            'display' => $event->poster_display_path,
            'original' => $event->poster_path,
            default => null,
        };
        abort_unless($path, 404);
        $disk = Storage::disk(config('filesystems.event_posters_disk'));
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
