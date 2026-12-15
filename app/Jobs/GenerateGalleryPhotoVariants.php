<?php

namespace App\Jobs;

use App\Models\GalleryPhoto;
use App\Services\GalleryPhotoVariantService;
use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class GenerateGalleryPhotoVariants implements ShouldBeUnique, ShouldQueue
{
    use Batchable;
    use Queueable;

    public int $tries = 3;

    public array $backoff = [5, 30, 120];

    public function __construct(public int $photoId) {}

    public function uniqueId(): string
    {
        return (string) $this->photoId;
    }

    public function handle(GalleryPhotoVariantService $variants): void
    {
        $photo = GalleryPhoto::query()->findOrFail($this->photoId);
        $photo->update(['variants_status' => 'processing', 'variants_error' => null]);

        try {
            $variants->generate($photo);
            $photo->update(['variants_status' => 'ready']);
        } catch (Throwable $exception) {
            $photo->update(['variants_status' => 'failed', 'variants_error' => $exception->getMessage()]);
            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        GalleryPhoto::query()->whereKey($this->photoId)->update([
            'variants_status' => 'failed',
            'variants_error' => $exception?->getMessage(),
        ]);
    }
}
