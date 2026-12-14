<?php

use App\Models\LeadershipCategory;
use App\Models\LeadershipOfficer;
use App\Models\LeadershipTerm;
use App\Models\OfficerProfile;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the office and board page shows the published visible leadership structure', function () {
    $term = LeadershipTerm::factory()->create([
        'name' => '2026–2027 Board',
        'status' => 'published',
        'published_at' => now(),
    ]);
    $category = LeadershipCategory::factory()->create(['leadership_term_id' => $term->id, 'name' => 'National Officers']);
    $visibleProfile = OfficerProfile::factory()->create(['full_name' => 'Visible Officer']);
    LeadershipOfficer::factory()->create([
        'officer_profile_id' => $visibleProfile->id,
        'leadership_term_id' => $term->id,
        'leadership_category_id' => $category->id,
        'position' => 'President',
    ]);
    $hiddenProfile = OfficerProfile::factory()->create(['full_name' => 'Hidden Officer']);
    LeadershipOfficer::factory()->create([
        'officer_profile_id' => $hiddenProfile->id,
        'leadership_term_id' => $term->id,
        'leadership_category_id' => $category->id,
        'position' => 'Secretary',
        'is_visible' => false,
    ]);

    $this->get(route('office-and-board'))
        ->assertOk()
        ->assertSee('2026–2027 Board')
        ->assertSee('Visible Officer')
        ->assertDontSee('Hidden Officer');
});

test('the office and board page explains when no leadership term is published', function () {
    $this->get(route('office-and-board'))
        ->assertOk()
        ->assertSee('Leadership information is being prepared.');
});
