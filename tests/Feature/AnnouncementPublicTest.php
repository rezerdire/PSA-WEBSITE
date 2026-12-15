<?php

use App\Models\Announcement;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the announcement archive shows only active published announcements', function () {
    $visible = Announcement::factory()->create([
        'title' => 'Visible notice',
        'status' => 'published',
        'published_at' => now()->subDay(),
        'expires_at' => now()->addDay(),
    ]);
    Announcement::factory()->create(['title' => 'Expired notice', 'status' => 'published', 'expires_at' => now()->subMinute()]);
    Announcement::factory()->create(['title' => 'Draft notice', 'status' => 'draft']);

    $this->get('/announcements')
        ->assertOk()
        ->assertSee('Visible notice')
        ->assertDontSee('Expired notice')
        ->assertDontSee('Draft notice');

    $this->get("/announcements/{$visible->slug}")
        ->assertOk()
        ->assertSee('Visible notice')
        ->assertSee($visible->body);
});

test('the homepage prioritizes urgent announcements and offers an archive link for overflow', function () {
    Announcement::factory()->count(5)->create(['status' => 'published', 'published_at' => now()]);
    Announcement::factory()->create([
        'title' => 'Urgent society notice',
        'status' => 'published',
        'priority' => 'urgent',
        'published_at' => now(),
    ]);

    $this->get('/')
        ->assertOk()
        ->assertSeeInOrder(['Urgent society notice', 'View all announcements'])
        ->assertSee(route('announcements.index'));
});

test('draft announcements cannot be opened publicly', function () {
    $draft = Announcement::factory()->create(['status' => 'draft']);

    $this->get("/announcements/{$draft->slug}")->assertNotFound();
});
