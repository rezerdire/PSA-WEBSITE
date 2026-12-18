<?php

namespace App\Services;

use App\Models\Member;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;

class MemberPhotoStorage
{
    public function __construct(private readonly LegacyMemberPhotoService $normalizer) {}

    /** @param array<string, float|int> $crop */
    /** @return array{disk: string, path: string, original_name: string, mime_type: string, size: int, width: int, height: int} */
    public function store(Member $member, UploadedFile $upload, array $crop = []): array
    {
        $contents = $upload->get();
        $normalized = $this->normalizer->normalizeImage($contents, $crop);
        if ($normalized === null) {
            throw new InvalidArgumentException('The member photo must be a JPEG, PNG, or WebP image with a safe size.');
        }

        $diskName = 'local';
        $path = 'member-photos/'.$member->id.'/'.Str::uuid().'.jpg';
        Storage::disk($diskName)->put($path, $normalized['contents']);

        return [
            'disk' => $diskName,
            'path' => $path,
            'original_name' => $upload->getClientOriginalName(),
            'mime_type' => 'image/jpeg',
            'size' => strlen($normalized['contents']),
            'width' => $normalized['width'],
            'height' => $normalized['height'],
        ];
    }
}
