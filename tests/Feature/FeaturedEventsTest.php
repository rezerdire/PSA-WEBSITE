<?php

use App\Models\Announcement;
use App\Models\Event;
use App\Models\GalleryAlbum;
use App\Models\GalleryPhoto;
use App\Models\User;
use App\Services\AnnouncementImageStorage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

test('the homepage hides an empty events section', function () {
    $this->get('/')->assertOk()->assertDontSee('Events &amp; programs.', false);

});

test('the homepage shows published announcements and hides unpublished updates', function () {
    Announcement::factory()->create([
        'title' => 'Important society update',
        'summary' => 'A published update for members.',
        'status' => 'published',
        'published_at' => now(),
    ]);
    Announcement::factory()->create([
        'title' => 'Internal draft update',
        'status' => 'draft',
    ]);
    Announcement::factory()->create([
        'title' => 'Scheduled update',
        'status' => 'published',
        'published_at' => now()->addDay(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Announcements.')
        ->assertSee('Important society update')
        ->assertDontSee('Internal draft update')
        ->assertDontSee('Scheduled update');
});

test('announcement photos are stored as original and display variants', function () {
    Storage::fake('public');
    config(['filesystems.announcement_images_disk' => 'public']);

    $stored = app(AnnouncementImageStorage::class)->store(UploadedFile::fake()->image('announcement.jpg', 800, 600));

    Storage::disk('public')->assertExists($stored['photo_path']);
    Storage::disk('public')->assertExists($stored['photo_display_path']);

    app(AnnouncementImageStorage::class)->delete($stored['photo_path'], $stored['photo_display_path']);

    Storage::disk('public')->assertMissing($stored['photo_path']);
    Storage::disk('public')->assertMissing($stored['photo_display_path']);
});

test('the homepage shows random photos from published gallery albums', function () {
    $publishedAlbum = GalleryAlbum::query()->create([
        'title' => 'Published gallery',
        'slug' => 'published-gallery',
        'status' => 'published',
        'published_at' => now(),
    ]);
    $draftAlbum = GalleryAlbum::query()->create([
        'title' => 'Draft gallery',
        'slug' => 'draft-gallery',
        'status' => 'draft',
    ]);

    $publishedPhoto = GalleryPhoto::query()->create([
        'gallery_album_id' => $publishedAlbum->id,
        'title' => 'Homepage gallery photo',
        'alt_text' => 'Homepage gallery photo',
        'original_path' => 'gallery/originals/homepage.jpg',
        'display_path' => 'gallery/variants/homepage-display.jpg',
        'thumbnail_path' => 'gallery/variants/homepage-thumbnail.jpg',
        'original_filename' => 'homepage.jpg',
        'checksum' => str_repeat('a', 64),
        'mime_type' => 'image/jpeg',
    ]);
    $publishedAlbum->update(['cover_photo_id' => $publishedPhoto->id]);
    GalleryPhoto::query()->create([
        'gallery_album_id' => $draftAlbum->id,
        'title' => 'Draft gallery photo',
        'alt_text' => 'Draft gallery photo',
        'original_path' => 'gallery/originals/draft.jpg',
        'thumbnail_path' => 'gallery/variants/draft-thumbnail.jpg',
        'original_filename' => 'draft.jpg',
        'checksum' => str_repeat('b', 64),
        'mime_type' => 'image/jpeg',
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Moments from the society.')
        ->assertDontSee('Draft gallery photo');
});

test('a single published event appears without supporting announcements', function () {
    Event::create(['title' => 'One program', 'category' => 'Education', 'status' => 'published']);

    $this->get('/')->assertOk()->assertSee('One program')->assertDontSee('More events and announcements');
});

test('the homepage shows published events in featured and display order only', function () {
    Event::create(['title' => 'Private draft', 'category' => 'Education', 'status' => 'draft']);
    Event::create(['title' => 'Archived announcement', 'category' => 'Education', 'status' => 'archived']);
    Event::create(['title' => 'Second item', 'category' => 'Education', 'status' => 'published', 'sort_order' => 2]);
    Event::create(['title' => 'Featured event', 'category' => 'Competition', 'status' => 'published', 'is_featured' => true, 'sort_order' => 9]);
    Event::create(['title' => 'Earlier featured event', 'category' => 'Workshop', 'status' => 'published', 'is_featured' => true, 'sort_order' => 1]);
    Event::create(['title' => 'First item', 'category' => 'Education', 'status' => 'published', 'sort_order' => 1]);

    $this->get('/')->assertOk()->assertSeeInOrder(['Earlier featured event', 'Featured event', 'First item', 'Second item'])->assertDontSee('Private draft')->assertDontSee('Archived announcement');
});

test('poster files are public only for published events or administrators', function () {
    Storage::fake('local');
    config(['filesystems.event_posters_disk' => 'local']);
    Storage::disk('local')->put('event-posters/test.jpg', 'poster');
    $event = Event::create(['title' => 'Draft', 'category' => 'Event', 'status' => 'draft', 'poster_path' => 'event-posters/test.jpg', 'poster_display_path' => 'event-posters/test.jpg', 'poster_alt' => 'Poster']);
    $url = route('events.poster', ['event' => $event, 'variant' => 'original']);

    $this->get($url)->assertNotFound();
    $this->actingAs(User::factory()->create())->get($url)->assertNotFound();
    $admin = User::factory()->create();
    $this->actingAs($admin)->get($url)->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    $this->get(route('events.poster', ['event' => $event, 'variant' => 'invalid']))->assertNotFound();
    $event->update(['status' => 'published']);
    auth()->logout();
    $this->get($url)->assertOk();
});
