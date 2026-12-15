<?php

use App\Models\Event;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the recent events page shows the supplied featured announcement and published events', function () {
    Event::query()->create([
        'title' => 'Published activity',
        'category' => 'Education',
        'status' => 'published',
    ]);
    Event::query()->create([
        'title' => 'Private draft',
        'category' => 'Education',
        'status' => 'draft',
    ]);

    $this->get(route('recent-events'))
        ->assertOk()
        ->assertSee('Recent events')
        ->assertSee('PSA Interesting Case Competition 2026')
        ->assertSee('Published activity')
        ->assertDontSee('Private draft');
});

test('the homepage links the membership form as a download', function () {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Download membership form')
        ->assertSee('PDF')
        ->assertSee(route('membership-form.download'));
});

test('the membership form download returns the supplied PDF', function () {
    $this->get(route('membership-form.download'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('Content-Disposition', 'attachment; filename="PSA Membership Form.pdf"');
});
