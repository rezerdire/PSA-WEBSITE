<?php

test('the chapter presidents page groups chapters by region without CV actions', function () {
    $this->withoutMiddleware();
    $this->get(route('chapter-presidents'))
        ->assertOk()
        ->assertSee('Chapter Presidents')
        ->assertSee('Luzon')
        ->assertSee('Baguio')
        ->assertSee('Visayas')
        ->assertSee('Mindanao')
        ->assertDontSee('Download CV');
});
