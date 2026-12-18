<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MemberPhotoController extends Controller
{
    public function __invoke(Member $member): Response
    {
        Gate::authorize('view', $member);

        $photo = $member->approvedPhoto;
        abort_unless($photo && Storage::disk($photo->disk)->exists($photo->path), 404);

        return response(Storage::disk($photo->disk)->get($photo->path), 200, [
            'Cache-Control' => 'private, max-age=3600',
            'Content-Disposition' => 'inline; filename="member-'.$member->member_id_no.'.jpg"',
            'Content-Type' => $photo->mime_type,
        ]);
    }
}
