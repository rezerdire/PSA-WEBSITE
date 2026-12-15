<?php

use App\Models\Announcement;
use App\Models\User;
use App\Services\AnnouncementEditor;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('authenticated admins can open the announcement create form', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/announcements/create')
        ->assertOk()
        ->assertSee('Announcement poster (optional)')
        ->assertSee('Leave blank to generate it from the announcement body.');
});

test('authenticated admins can open an announcement edit form', function () {
    $announcement = Announcement::factory()->create();

    $this->actingAs(User::factory()->create())
        ->get("/admin/announcements/{$announcement->slug}/edit")
        ->assertOk()
        ->assertSee('Announcement poster (optional)');
});

test('authenticated admins can open the announcements list', function () {
    $this->actingAs(User::factory()->create())
        ->get('/admin/announcements')
        ->assertOk()
        ->assertSee('Announcements');
});

test('authenticated admins can create announcements and receive an automatic summary', function () {
    $this->actingAs(User::factory()->create());

    $announcement = app(AnnouncementEditor::class)->save(new Announcement, [
        'title' => 'Society update',
        'body' => 'This is the full announcement body for members.',
        'status' => 'draft',
        'sort_order' => 0,
    ]);

    expect($announcement->summary)->toBe('This is the full announcement body for members.');
});
