<?php

use App\Filament\Resources\Events\Pages\ManageEvents;
use App\Models\Event;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->admin = User::factory()->create();
});

test('administrators can create, publish, edit, archive and delete events', function () {
    $this->actingAs($this->admin);
    $screen = Livewire::test(ManageEvents::class)->callAction(TestAction::make('create')->table(), data: ['title' => 'Research program', 'category' => 'Education', 'status' => 'draft', 'sort_order' => 0])->assertHasNoActionErrors();
    $event = Event::where('title', 'Research program')->firstOrFail();
    $screen->callAction(TestAction::make('edit')->table($event), data: ['title' => 'Updated program', 'category' => 'Education', 'status' => 'published', 'sort_order' => 0])->assertHasNoActionErrors();
    expect($event->fresh()->status)->toBe('published')->and($event->fresh()->title)->toBe('Updated program');
    $screen->callAction(TestAction::make('edit')->table($event), data: ['title' => 'Updated program', 'category' => 'Education', 'status' => 'archived', 'sort_order' => 0])->assertHasNoActionErrors();
    expect($event->fresh()->status)->toBe('archived');
    $screen->callAction(TestAction::make('delete')->table($event));
    $this->assertModelMissing($event);
});

test('event forms reject incomplete and unsafe data', function () {
    $this->actingAs($this->admin);
    Livewire::test(ManageEvents::class)->callAction(TestAction::make('create')->table(), data: ['title' => '', 'category' => '', 'cta_label' => 'Open', 'cta_url' => 'javascript:alert(1)', 'status' => 'draft', 'sort_order' => 0])->assertHasActionErrors(['title', 'category', 'cta_url']);
    $this->assertDatabaseCount('events', 0);
});

test('posters require safe images and descriptive alternative text', function () {
    Storage::fake('local');
    $this->actingAs($this->admin);
    Livewire::test(ManageEvents::class)->callAction(TestAction::make('create')->table(), data: ['title' => 'Program', 'category' => 'Event', 'status' => 'draft', 'sort_order' => 0, 'poster_upload' => UploadedFile::fake()->image('poster.jpg')])->assertHasActionErrors(['poster_alt']);
    Livewire::test(ManageEvents::class)->callAction(TestAction::make('create')->table(), data: ['title' => 'Program', 'category' => 'Event', 'status' => 'draft', 'sort_order' => 0, 'poster_alt' => 'Poster', 'poster_upload' => UploadedFile::fake()->create('poster.svg', 1, 'image/svg+xml')])->assertHasActionErrors(['poster_upload']);
});

test('authenticated users can manage events', function () {
    $this->actingAs(User::factory()->create())->get(route('filament.admin.resources.events.index'))->assertOk();
});

test('poster variants preserve orientation and replacements remove old files', function (int $width, int $height, int $displayWidth, int $displayHeight) {
    Storage::fake('local');
    config(['filesystems.event_posters_disk' => 'local']);
    $this->actingAs($this->admin);
    $screen = Livewire::test(ManageEvents::class)->callAction(TestAction::make('create')->table(), data: ['title' => 'Program', 'category' => 'Event', 'status' => 'draft', 'sort_order' => 0, 'poster_alt' => 'Program poster', 'poster_upload' => UploadedFile::fake()->image('poster.jpg', $width, $height)])->assertHasNoActionErrors();
    $event = Event::where('title', 'Program')->firstOrFail();
    expect($event->poster_width)->toBe($width)->and($event->poster_height)->toBe($height);
    Storage::disk('local')->assertExists([$event->poster_path, $event->poster_display_path]);
    $variant = getimagesizefromstring(Storage::disk('local')->get($event->poster_display_path));
    expect($variant[0])->toBe($displayWidth)->and($variant[1])->toBe($displayHeight);
    $old = [$event->poster_path, $event->poster_display_path];
    $screen->callAction(TestAction::make('edit')->table($event), data: ['title' => 'Program', 'category' => 'Event', 'status' => 'draft', 'sort_order' => 0, 'poster_alt' => 'Program poster', 'poster_upload' => UploadedFile::fake()->image('new.png', 100, 100)])->assertHasNoActionErrors();
    Storage::disk('local')->assertMissing($old);
    $paths = [$event->fresh()->poster_path, $event->fresh()->poster_display_path];
    $screen->callAction(TestAction::make('delete')->table($event));
    Storage::disk('local')->assertMissing($paths);
})->with([[120, 240, 120, 240], [240, 120, 240, 120], [120, 120, 120, 120], [2400, 1200, 1600, 800]]);
