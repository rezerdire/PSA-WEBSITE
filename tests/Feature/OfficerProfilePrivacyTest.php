<?php

use App\Models\OfficerProfile;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('private officer profiles are excluded from the public chart', function () {
    $profile = OfficerProfile::factory()->create([
        'full_name' => 'Private Officer',
        'is_visible' => false,
    ]);

    $this->get(route('office-and-board'))
        ->assertOk()
        ->assertDontSee($profile->full_name);
});

test('officer profiles do not expose CV downloads', function () {
    $profile = OfficerProfile::factory()->create([
        'full_name' => 'Approved Officer',
        'is_visible' => true,
        'cv_is_visible' => true,
        'cv_path' => 'officer-profiles/cv/approved-officer.pdf',
    ]);

    $this->get(route('office-and-board'))
        ->assertOk()
        ->assertDontSee('Download CV')
        ->assertDontSee('Open CV');

    $this->get('/about-us/officers/1/cv')->assertNotFound();
});
