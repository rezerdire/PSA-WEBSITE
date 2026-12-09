<?php

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('the homepage uses https asset URLs behind a trusted proxy', function () {
    config(['trustedproxy.proxies' => '*']);

    $this->withHeaders([
        'X-Forwarded-Proto' => 'https',
        'X-Forwarded-Host' => 'untrusted.example',
    ])->get('http://localhost/')
        ->assertOk()
        ->assertSee('https://localhost/build/', false)
        ->assertDontSee('untrusted.example');
});
