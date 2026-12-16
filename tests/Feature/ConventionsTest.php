<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the 2026 convention page shows midyear and annual convention sections', function () {
    $this->get(route('conventions.year', ['year' => 2026]))
        ->assertOk()
        ->assertSee('Midyear Convention 2026')
        ->assertSee('PSA 58th Annual Convention & Post Graduate Course 2026')
        ->assertSee('November 25–27, 2026')
        ->assertSee(route('convention.show'), false);
});
