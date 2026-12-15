<?php

namespace App\Services;

use App\Jobs\GenerateGalleryPhotoVariants;
use App\Models\GalleryAlbum;
use App\Models\GalleryCategory;
use App\Models\GalleryDay;
use App\Models\GalleryPhoto;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use RuntimeException;

class GalleryPhotoUploadService
{
    public function store(
        GalleryAlbum $album,
        UploadedFile|TemporaryUploadedFile $file,
        ?string $dayName = null,
        ?string $categoryName = null
    ): GalleryPhoto {
        return $this->storeContents(
            $album,
            $file->get(),
            $file->getClientOriginalName(),
            $dayName,
            $categoryName,
        );
    }

    public function storeContents(
        GalleryAlbum $album,
        string $contents,
        string $originalFilename,
        ?string $dayName = null,
        ?string $categoryName = null,
        bool $queueVariants = true,
        ?string $importedAt = null
    ): GalleryPhoto {
        $info = @getimagesizefromstring($contents);
        $mime = $info['mime'] ?? null;
        $extension = match ($mime) {
            'image/jpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            default => null,
        };

        if (! $info || ! $extension || ! in_array($mime, config('gallery.allowed_mimes', []), true)) {
            throw new RuntimeException("The file [{$originalFilename}] is not a supported gallery image.");
        }

        $checksum = hash('sha256', $contents);
        $existing = GalleryPhoto::query()
            ->where('gallery_album_id', $album->id)
            ->where('checksum', $checksum)
            ->first();

        if ($existing) {
            return $existing;
        }

        $day = $dayName ? $this->findOrCreateTaxonomy($album, GalleryDay::class, $dayName) : null;
        $category = $categoryName ? $this->findOrCreateTaxonomy($album, GalleryCategory::class, $categoryName) : null;
        $disk = Storage::disk(config('gallery.disk', 'public'));
        $path = trim(config('gallery.originals_path', 'gallery/originals'), '/').'/'.$album->slug.'/'.Str::uuid().'.'.$extension;

        if (! $disk->put($path, $contents)) {
            throw new RuntimeException("The file [{$originalFilename}] could not be stored.");
        }

        try {
            $photo = GalleryPhoto::query()->create([
                'gallery_album_id' => $album->id,
                'gallery_day_id' => $day?->id,
                'gallery_category_id' => $category?->id,
                'original_path' => $path,
                'original_filename' => $originalFilename,
                'checksum' => $checksum,
                'mime_type' => $mime,
                'width' => $info[0],
                'height' => $info[1],
                'imported_at' => $importedAt ?: now(),
                'sort_order' => (int) GalleryPhoto::query()->where('gallery_album_id', $album->id)->max('sort_order') + 1,
            ]);
        } catch (\Throwable $exception) {
            $disk->delete($path);
            throw $exception;
        }

        if ($queueVariants) {
            GenerateGalleryPhotoVariants::dispatch($photo->id);
        }

        return $photo;
    }

    /**
     * @template TModel of GalleryDay|GalleryCategory
     *
     * @param  class-string<TModel>  $model
     * @return TModel
     */
    private function findOrCreateTaxonomy(GalleryAlbum $album, string $model, string $name): GalleryDay|GalleryCategory
    {
        $slug = Str::slug($name);

        return $model::query()->firstOrCreate(
            ['gallery_album_id' => $album->id, 'slug' => $slug],
            ['name' => Str::of($name)->replace(['-', '_'], ' ')->squish()->title()->toString()]
        );
    }
}
