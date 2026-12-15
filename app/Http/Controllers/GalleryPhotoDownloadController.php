<?php

namespace App\Http\Controllers;

use App\Models\GalleryPhoto;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GalleryPhotoDownloadController extends Controller
{
    public function __invoke(GalleryPhoto $photo): StreamedResponse
    {
        abort_unless($photo->album()->published()->exists(), 404);

        return Storage::disk(config('gallery.disk', 'public'))->download(
            $photo->original_path,
            $photo->original_filename,
            ['Content-Type' => $photo->mime_type],
        );
    }
}
