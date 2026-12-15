<?php

use App\Models\ChapterPresident;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the chapter presidents page uses published database records without filesystem duplicates', function () {
    $this->withoutMiddleware();

    foreach ([
        ['region' => 'Luzon', 'chapter_name' => 'Luzon Regional Director', 'president_name' => 'Clement Arthur S. Torio, MD', 'is_regional_lead' => true],
        ['region' => 'Luzon', 'chapter_name' => 'Baguio-Benguet Mountain Province', 'president_name' => 'Margarette Aiza M. Belvis, MD', 'is_regional_lead' => false],
        ['region' => 'Visayas', 'chapter_name' => 'Visayas Regional Director', 'president_name' => 'Rex L. Cañete, MD', 'is_regional_lead' => true],
        ['region' => 'Mindanao', 'chapter_name' => 'Mindanao Regional Director', 'president_name' => 'Miriam Elaine A. Tiblani, MD', 'is_regional_lead' => true],
    ] as $record) {
        ChapterPresident::query()->create($record + ['is_published' => true, 'sort_order' => 0]);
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
