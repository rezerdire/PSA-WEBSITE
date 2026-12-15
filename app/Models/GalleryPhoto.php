<?php

namespace App\Models;

use Database\Factories\GalleryPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['gallery_album_id', 'gallery_day_id', 'gallery_category_id', 'title', 'alt_text', 'original_path', 'display_path', 'thumbnail_path', 'original_filename', 'checksum', 'mime_type', 'width', 'height', 'sort_order', 'metadata', 'variants_status', 'variants_error', 'imported_at'])]
class GalleryPhoto extends Model
{
    /** @use HasFactory<GalleryPhotoFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::deleting(function (self $photo): void {
            GalleryAlbum::query()->where('cover_photo_id', $photo->id)->update(['cover_photo_id' => null]);
            Storage::disk(config('gallery.disk', 'public'))->delete(array_filter([
                $photo->original_path,
                $photo->display_path,
                $photo->thumbnail_path,
            ]));
        });
    }

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'imported_at' => 'datetime',
            'width' => 'integer',
            'height' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function album(): BelongsTo
    {
        return $this->belongsTo(GalleryAlbum::class, 'gallery_album_id');
    }

    public function day(): BelongsTo
    {
        return $this->belongsTo(GalleryDay::class, 'gallery_day_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GalleryCategory::class, 'gallery_category_id');
    }

    public function url(string $variant = 'display'): string
    {
        $path = match ($variant) {
            'original' => $this->original_path,
            'thumbnail' => $this->thumbnail_path,
            default => $this->display_path,
        };

        return Storage::disk(config('gallery.disk', 'public'))->url($path ?: $this->original_path);
    }
}
