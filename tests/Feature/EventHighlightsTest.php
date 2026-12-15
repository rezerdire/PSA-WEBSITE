<?php

use App\Livewire\EventHighlights;
use App\Models\Event;
use App\Models\User;
use App\Services\EventVideoStorage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

test('the homepage hides event highlights without published videos', function () {
    Event::factory()->create(['status' => 'published']);

    $this->get('/')->assertOk()->assertDontSee('Event highlights.');
});

test('the homepage renders published event highlights and selects additional videos without navigation', function () {
    $first = Event::factory()->create([
        'title' => 'Featured surgical workshop',
        'status' => 'published',
        'is_featured' => true,
        'video_path' => 'events/videos/featured.mp4',
        'video_width' => 1920,
        'video_height' => 1080,
    ]);
    $second = Event::factory()->create([
        'title' => 'Regional anesthesia highlight',
        'status' => 'published',
        'video_path' => 'events/videos/regional.mp4',
        'video_width' => 1080,
        'video_height' => 1920,
    ]);
    Event::factory()->create(['title' => 'Draft video', 'video_path' => 'events/videos/draft.mp4']);

    $this->get('/')
        ->assertOk()
        ->assertSee('Event highlights.')
        ->assertSee('Featured surgical workshop')
        ->assertSee('Regional anesthesia highlight')
        ->assertDontSee('Draft video');

    Livewire::test(EventHighlights::class)
        ->assertSet('selectedVideoId', $first->id)
        ->call('selectVideo', $second->id)
        ->assertSet('selectedVideoId', $second->id);
});

test('event videos and thumbnails are stored and removed together', function () {
    Storage::fake('public');
    config(['filesystems.event_videos_disk' => 'public', 'filesystems.event_posters_disk' => 'public']);

    $stored = app(EventVideoStorage::class)->store(
        UploadedFile::fake()->create('highlight.mp4', 10, 'video/mp4'),
        UploadedFile::fake()->image('highlight-poster.jpg', 1080, 1920),
    );

    Storage::disk('public')->assertExists($stored['video_path']);
    Storage::disk('public')->assertExists($stored['video_poster_path']);
    Storage::disk('public')->assertExists($stored['video_poster_display_path']);

    app(EventVideoStorage::class)->delete($stored['video_path'], $stored['video_poster_path'], $stored['video_poster_display_path']);

    Storage::disk('public')->assertMissing($stored['video_path']);
    Storage::disk('public')->assertMissing($stored['video_poster_path']);
    Storage::disk('public')->assertMissing($stored['video_poster_display_path']);
});

test('the events admin module loads with highlight video columns', function () {
    $this->actingAs(User::factory()->create())->get('/admin/events')
        ->assertOk()
        ->assertSee('video_path');
});

test('published event videos are publicly streamable while drafts remain private', function () {
    Storage::fake('public');
    config(['filesystems.event_videos_disk' => 'public']);
    $event = Event::factory()->create(['status' => 'published', 'video_path' => 'events/videos/live.mp4']);
    Storage::disk('public')->put($event->video_path, 'video');

    $this->get(route('events.video', ['event' => $event, 'variant' => 'video']))->assertOk();

    $draft = Event::factory()->create(['video_path' => 'events/videos/draft.mp4']);
    Storage::disk('public')->put($draft->video_path, 'video');
    $this->get(route('events.video', ['event' => $draft, 'variant' => 'video']))->assertNotFound();
});
