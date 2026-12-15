<?php

use App\Models\GalleryAlbum;
use App\Services\GalleryImportService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

test('gallery imports nested folders as draft albums and skips duplicate checksums', function () {
    Bus::fake();
    Storage::fake('local');
    Storage::fake('public');
    $imageResource = imagecreatetruecolor(2, 2);
    ob_start();
    imagepng($imageResource);
    $image = ob_get_clean();
    imagedestroy($imageResource);
    Storage::disk('local')->put('gallery-import/ACA 2025/Day 1/Clinical/photo.png', $image);

    $service = app(GalleryImportService::class);
    $preview = $service->import(null, true);

    expect($preview['dry_run'])->toBeTrue()
        ->and($preview['photos_imported'])->toBe(1)
        ->and($preview['albums_created'])->toBe(0);

    $result = $service->import();
    $album = GalleryAlbum::query()->where('slug', 'aca-2025')->firstOrFail();

    expect($result['photos_imported'])->toBe(1)
        ->and($album->status)->toBe('draft')
        ->and($album->year)->toBe(2025)
        ->and($album->photos()->count())->toBe(1)
        ->and($album->days()->pluck('name')->all())->toBe(['Day 1'])
        ->and($album->categories()->pluck('name')->all())->toBe(['Clinical']);

    $repeat = $service->import();

    expect($repeat['photos_imported'])->toBe(0)
        ->and($repeat['photos_skipped'])->toBe(1);
});

test('gallery imports a selected folder or file path', function () {
    Bus::fake();
    Storage::fake('local');
    Storage::fake('public');
    $imageResource = imagecreatetruecolor(2, 2);
    ob_start();
    imagepng($imageResource);
    $image = ob_get_clean();
    imagedestroy($imageResource);
    Storage::disk('local')->put('gallery-import/Selected 2026/photo.png', $image);

    $result = app(GalleryImportService::class)->import('Selected 2026/photo.png');

    expect($result['photos_imported'])->toBe(1)
        ->and(GalleryAlbum::query()->where('slug', 'selected-2026')->exists())->toBeTrue();
});

test('draft gallery albums are not downloadable', function () {
    Storage::fake('public');
    $album = GalleryAlbum::query()->create([
        'title' => 'Draft Album',
        'slug' => 'draft-album',
        'status' => 'draft',
    ]);
    $photo = $album->photos()->create([
        'original_path' => 'gallery/originals/draft-album/photo.jpg',
        'original_filename' => 'photo.jpg',
        'checksum' => hash('sha256', 'photo'),
        'mime_type' => 'image/jpeg',
    ]);

    expect($this->get(route('gallery.photos.download', $photo))->status())->toBe(404);
});
