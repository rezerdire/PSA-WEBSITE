<?php

use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(LazilyRefreshDatabase::class);

test('the homepage hides an empty events section', function () {
    $this->get('/')->assertOk()->assertDontSee('Events &amp; programs.', false);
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
    $admin->forceFill(['is_admin' => true])->save();
    $this->actingAs($admin)->get($url)->assertOk()->assertHeader('Cache-Control', 'no-store, private');
    $this->get(route('events.poster', ['event' => $event, 'variant' => 'invalid']))->assertNotFound();
    $event->update(['status' => 'published']);
    auth()->logout();
    $this->get($url)->assertOk();
});
