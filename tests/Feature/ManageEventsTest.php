<?php

use App\Livewire\Admin\Events\ManageEvents;
use App\Models\Event;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

function eventAdmin(): User
{
    $user = User::factory()->create();
    $user->forceFill(['is_admin' => true])->save();

    return $user;
}

test('administrators can publish, edit, archive and delete events', function () {
    $this->actingAs(eventAdmin());
    $screen = Livewire::test(ManageEvents::class)->set('title', 'Research program')->set('category', 'Education')->set('status', 'draft')->call('save')->assertHasNoErrors();
    $event = Event::where('title', 'Research program')->firstOrFail();
    $screen->call('setStatus', $event->id, 'published');
    expect($event->fresh()->status)->toBe('published');
    $screen->call('edit', $event->id)->set('title', 'Updated program')->call('save')->assertHasNoErrors();
    expect($event->fresh()->title)->toBe('Updated program');
    $screen->call('setStatus', $event->id, 'archived');
    expect($event->fresh()->status)->toBe('archived');
    $screen->call('setStatus', $event->id, 'draft');
    expect($event->fresh()->status)->toBe('draft');
    $screen->call('delete', $event->id);
    $this->assertModelMissing($event);
});

test('the editor rejects incomplete and unsafe event data', function () {
    $this->actingAs(eventAdmin());
    Livewire::test(ManageEvents::class)->set('title', '')->set('category', '')->set('ctaLabel', 'Open')->set('ctaUrl', 'javascript:alert(1)')->call('save')->assertHasErrors(['title', 'category', 'ctaUrl']);
    $this->assertDatabaseCount('events', 0);
});

test('posters require a safe image and descriptive alternative text', function () {
    Storage::fake('local');
    $this->actingAs(eventAdmin());
    Livewire::test(ManageEvents::class)->set('title', 'Program')->set('category', 'Event')->set('poster', UploadedFile::fake()->image('poster.jpg'))->call('save')->assertHasErrors(['posterAlt']);
    Livewire::test(ManageEvents::class)->set('title', 'Program')->set('category', 'Event')->set('posterAlt', 'Poster')->set('poster', UploadedFile::fake()->create('poster.svg', 1, 'image/svg+xml'))->call('save')->assertHasErrors(['poster']);
    $this->assertDatabaseCount('events', 0);
});

test('non administrators cannot mutate events', function () {
    $this->actingAs(User::factory()->create());
    Livewire::test(ManageEvents::class)->assertForbidden();
});

test('poster variants preserve orientation and replacements remove old files', function (int $width, int $height, int $displayWidth, int $displayHeight) {
    Storage::fake('local');
    config(['filesystems.event_posters_disk' => 'local']);
    $this->actingAs(eventAdmin());
    $screen = Livewire::test(ManageEvents::class)->set('title', 'Program')->set('category', 'Event')->set('posterAlt', 'Program poster')->set('poster', UploadedFile::fake()->image('poster.jpg', $width, $height))->call('save')->assertHasNoErrors();
    $event = Event::where('title', 'Program')->firstOrFail();
    expect($event->poster_width)->toBe($width)->and($event->poster_height)->toBe($height);
    Storage::disk('local')->assertExists([$event->poster_path, $event->poster_display_path]);
    $variant = getimagesizefromstring(Storage::disk('local')->get($event->poster_display_path));
    expect($variant[0])->toBe($displayWidth)->and($variant[1])->toBe($displayHeight);
    $old = [$event->poster_path, $event->poster_display_path];
    $screen->call('edit', $event->id)->set('poster', UploadedFile::fake()->image('new.png', 100, 100))->call('save')->assertHasNoErrors();
    Storage::disk('local')->assertMissing($old);
    $paths = [$event->fresh()->poster_path, $event->fresh()->poster_display_path];
    $screen->call('delete', $event->id);
    Storage::disk('local')->assertMissing($paths);
})->with([[120, 240, 120, 240], [240, 120, 240, 120], [120, 120, 120, 120], [2400, 1200, 1600, 800]]);
