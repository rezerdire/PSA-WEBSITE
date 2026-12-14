<?php

namespace App\Http\Controllers;

use App\Models\OfficerProfile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OfficerProfileCvController extends Controller
{
    public function __invoke(OfficerProfile $profile): StreamedResponse
    {
        abort_unless($profile->is_visible && $profile->cv_is_visible && filled($profile->cv_path), 404);
        abort_unless(Storage::disk('local')->exists($profile->cv_path), 404);

        $extension = pathinfo($profile->cv_path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('local')->download($profile->cv_path, "{$profile->full_name}-CV.{$extension}");
    }
}
