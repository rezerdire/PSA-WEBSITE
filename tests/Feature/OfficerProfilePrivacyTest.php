<?php

use App\Models\OfficerProfile;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;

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

test('cv downloads require an approved visible profile and document', function () {
    Storage::fake('local');
    $profile = OfficerProfile::factory()->create([
        'full_name' => 'Approved Officer',
        'is_visible' => true,
        'cv_is_visible' => true,
        'cv_path' => 'officer-profiles/cv/approved-officer.pdf',
    ]);
    Storage::disk('local')->put($profile->cv_path, 'approved cv');

    $this->get(route('officers.cv', $profile))
        ->assertOk()
        ->assertHeader('Content-Disposition', 'attachment; filename="Approved Officer-CV.pdf"');

    $profile->update(['cv_is_visible' => false]);

    $this->get(route('officers.cv', $profile))->assertNotFound();
});
