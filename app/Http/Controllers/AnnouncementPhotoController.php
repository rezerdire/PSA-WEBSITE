<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AnnouncementPhotoController extends Controller
{
    public function __invoke(Request $request, Announcement $announcement, string $variant): StreamedResponse
    {
        abort_unless($announcement->status === 'published' || $request->user() !== null, 404);

        $path = match ($variant) {
            'display' => $announcement->photo_display_path,
            'original' => $announcement->photo_path,
            default => null,
        };

        abort_unless($path, 404);
        $disk = Storage::disk(config('filesystems.announcement_images_disk', 'public'));
        abort_unless($disk->exists($path), 404);

        return $disk->response($path, null, ['Cache-Control' => 'private, no-store', 'X-Content-Type-Options' => 'nosniff']);
    }
}
