<?php

use App\Models\ConventionAttendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Routing\Middleware\ThrottleRequests;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware(ThrottleRequests::class);
    $this->withSession(['_token' => 'test-token'])->withHeader('X-CSRF-TOKEN', 'test-token');
    config([
        'midyear.evaluation_form_url' => 'https://forms.example.test/midyear-evaluation',
        'midyear.evaluation_responses_csv_url' => 'https://sheets.example.test/midyear-responses',
    ]);
    Http::preventStrayRequests();
    ConventionAttendee::create([
        'convention_key' => 'midyear-2026',
        'psa_id' => 'midyear-123',
        'record_type' => 'member',
        'first_name' => 'Alex',
        'last_name' => 'Midyear',
    ]);
});

test('midyear attendees can complete evaluation and download a certificate', function () {
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nMIDYEAR-123\n")]);

    $this->post(route('midyear.evaluation.check'), ['psa_id' => 'midyear-123'])
        ->assertOk()
        ->assertSee('Download certificate');

    $this->post(route('midyear.evaluation.certificate'), ['psa_id' => 'midyear-123'])
        ->assertOk()
        ->assertHeader('content-type', 'application/pdf');

    $this->assertDatabaseHas('convention_certificate_downloads', [
        'convention_attendee_id' => ConventionAttendee::first()->id,
        'download_source' => 'attendee',
    ]);
});
