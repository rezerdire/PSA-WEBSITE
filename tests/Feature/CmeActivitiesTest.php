<?php

use App\Models\Event;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the CME activities page filters published events by year', function () {
    Event::factory()->create([
        'title' => 'Tagisan ng Talino 2026',
        'event_date' => '2026-08-15',
        'status' => 'published',
    ]);
    Event::factory()->create([
        'title' => 'Research Forum 2027',
        'event_date' => '2027-10-15',
        'status' => 'published',
    ]);
    Event::factory()->create([
        'title' => 'Unpublished CME activity',
        'event_date' => '2026-09-15',
        'status' => 'draft',
    ]);

    $this->get(route('cme-activities.year', ['year' => 2026]))
        ->assertOk()
        ->assertSee('Tagisan ng Talino 2026')
        ->assertDontSee('Research Forum 2027')
        ->assertDontSee('Unpublished CME activity')
        ->assertSee(route('cme-activities.year', ['year' => 2027]), false);
});
