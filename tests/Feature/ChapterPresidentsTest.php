<?php

use App\Models\ChapterPresident;
use App\Models\LeadershipTerm;
use App\Services\LeadershipStructure;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the chapter presidents page uses published database records without filesystem duplicates', function () {
    $this->withoutMiddleware();

    $term = LeadershipTerm::factory()->create([
        'name' => '2025–2026',
        'status' => 'published',
        'starts_at' => '2025-01-01',
        'ends_at' => '2026-12-31',
        'published_at' => now(),
    ]);

    foreach ([
        ['region' => 'Luzon', 'chapter_name' => 'Luzon Regional Director', 'president_name' => 'Clement Arthur S. Torio, MD', 'is_regional_lead' => true],
        ['region' => 'Luzon', 'chapter_name' => 'Baguio-Benguet Mountain Province', 'president_name' => 'Margarette Aiza M. Belvis, MD', 'is_regional_lead' => false],
        ['region' => 'Visayas', 'chapter_name' => 'Visayas Regional Director', 'president_name' => 'Rex L. Cañete, MD', 'is_regional_lead' => true],
        ['region' => 'Mindanao', 'chapter_name' => 'Mindanao Regional Director', 'president_name' => 'Miriam Elaine A. Tiblani, MD', 'is_regional_lead' => true],
    ] as $record) {
        ChapterPresident::query()->create($record + ['leadership_term_id' => $term->id, 'is_published' => true, 'sort_order' => 0]);
    }

    $this->get(route('chapter-presidents'))
        ->assertOk()
        ->assertSee('Chapter Presidents')
        ->assertSee('Margarette Aiza M. Belvis, MD')
        ->assertSee('Rex L. Cañete, MD')
        ->assertSee('Miriam Elaine A. Tiblani, MD')
        ->assertDontSee('Belvis Baguio')
        ->assertDontSee('Chan Cebu')
        ->assertDontSee('Postrero Bukidnon')
        ->assertDontSee('Download CV');
});
test('the chapter presidents page renders the selected historical roster', function () {
    $current = LeadershipTerm::factory()->create([
        'name' => '2025–2026',
        'status' => 'published',
        'starts_at' => '2025-01-01',
        'ends_at' => '2026-12-31',
        'published_at' => now(),
    ]);
    $archive = LeadershipTerm::factory()->create([
        'name' => '2024 Archive',
        'status' => 'archived',
        'starts_at' => '2024-01-01',
        'ends_at' => '2024-12-31',
    ]);
    ChapterPresident::factory()->create([
        'leadership_term_id' => $current->id,
        'region' => 'Luzon',
        'chapter_name' => 'Current Chapter',
        'president_name' => 'Current President',
    ]);
    ChapterPresident::factory()->create([
        'leadership_term_id' => $archive->id,
        'region' => 'Luzon',
        'chapter_name' => 'Historical Chapter',
        'president_name' => 'Historical President',
    ]);

    $this->get(route('chapter-presidents', ['term' => $archive->id]))
        ->assertOk()
        ->assertSee('2024 Archive')
        ->assertSee('Historical President')
        ->assertDontSee('Current President');
});
test('a chapter roster can be imported into another term for editing', function () {
    $source = LeadershipTerm::factory()->create();
    $destination = LeadershipTerm::factory()->create();
    $record = ChapterPresident::factory()->create([
        'leadership_term_id' => $source->id,
        'chapter_name' => 'Reusable Chapter',
    ]);

    $count = app(LeadershipStructure::class)->importChapterPresidents($source, $destination);

    expect($count)->toBe(1);

    $this->assertDatabaseHas('chapter_presidents', [
        'leadership_term_id' => $destination->id,
        'chapter_name' => $record->chapter_name,
        'president_name' => $record->president_name,
    ]);
});
