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

test('the office and board page renders a selected archived roster', function () {
    $term = LeadershipTerm::factory()->create([
        'name' => '2024 Archive',
        'status' => 'archived',
        'starts_at' => '2024-01-01',
        'ends_at' => '2024-12-31',
    ]);
    $category = LeadershipCategory::factory()->create([
        'leadership_term_id' => $term->id,
        'name' => 'Board of Directors',
    ]);
    $profile = OfficerProfile::factory()->create(['full_name' => 'Historical Officer']);
    LeadershipOfficer::factory()->create([
        'officer_profile_id' => $profile->id,
        'leadership_term_id' => $term->id,
        'leadership_category_id' => $category->id,
        'position' => 'Past President',
    ]);

    $this->get(route('office-and-board', ['term' => $term->id]))
        ->assertOk()
        ->assertSee('2024 Archive')
        ->assertSee('Historical Officer')
        ->assertSee('Historical leadership record.');
});

test('the office and board page explains when no leadership term is published', function () {
    $this->get(route('office-and-board'))
        ->assertOk()
        ->assertSee('Leadership information is being prepared.');
});
test('a regional officer is mirrored into the chapter presidents table', function () {
    $term = LeadershipTerm::factory()->create([
        'status' => 'published',
        'published_at' => now(),
    ]);
    $category = LeadershipCategory::factory()->create([
        'leadership_term_id' => $term->id,
        'name' => 'Regional Directors',
    ]);
    $profile = OfficerProfile::factory()->create([
        'full_name' => 'Regional Test Director',
        'photo_path' => 'organization/officers/regional-test.webp',
    ]);

    LeadershipOfficer::factory()->create([
        'officer_profile_id' => $profile->id,
        'leadership_term_id' => $term->id,
        'leadership_category_id' => $category->id,
        'position' => 'Regional Director',
        'region' => 'Luzon',
        'sort_order' => 0,
        'is_visible' => true,
    ]);

    $this->assertDatabaseHas('chapter_presidents', [
        'leadership_term_id' => $term->id,
        'region' => 'Luzon',
        'chapter_name' => 'Luzon Regional Director',
        'president_name' => 'Regional Test Director',
        'photo_path' => 'organization/officers/regional-test.webp',
        'is_regional_lead' => true,
    ]);
});
