<?php

use App\Models\ConventionAttendee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withSession(['_token' => 'test-token'])->withHeader('X-CSRF-TOKEN', 'test-token');
    config(['convention.evaluation_form_url' => 'https://forms.example.test/evaluation', 'convention.evaluation_responses_csv_url' => 'https://sheets.example.test/responses']);
    Http::preventStrayRequests();
    ConventionAttendee::create(['psa_id' => 'psa-123', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
});

test('unknown attendees cannot access the evaluation', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'unknown'])
        ->assertOk()->assertSee('could not find this PSA ID')->assertDontSee('Open Evaluation Form');
});

test('eligible attendees can open the evaluation', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nother\n")]);
    $this->post(route('convention.evaluation.check'), ['psa_id' => ' PSA-123 '])
        ->assertOk()->assertSee('Open Evaluation Form')->assertSee('Alex Example');
});

test('completed attendees can preview and download a certificate', function () {
    $this->withoutMiddleware(ThrottleRequests::class);
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nPSA-123\n")]);
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'psa-123'])
        ->assertOk()->assertSee('Download certificate')->assertDontSee('Open Evaluation Form');
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => 'psa-123', 'preview' => '1'])
        ->assertOk()->assertHeader('content-type', 'application/pdf')->assertHeader('cache-control', 'no-store, private');
    $this->assertDatabaseCount('convention_certificate_downloads', 0);
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => 'psa-123'])
        ->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->assertDatabaseCount('convention_certificate_downloads', 1);
});

test('certificate is denied until the evaluation is completed', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nother\n")]);
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => 'psa-123'])->assertForbidden();
    $this->assertDatabaseCount('convention_certificate_downloads', 0);
});

test('response sheet failures never grant access', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    Http::fake(['sheets.example.test/*' => Http::response('bad header', 200)]);
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'psa-123'])
        ->assertOk()->assertSee('could not verify the response sheet')->assertDontSee('Open Evaluation Form');
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => 'psa-123'])->assertServiceUnavailable();
});

test('missing configuration does not expose the form', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    config(['convention.evaluation_form_url' => null]);
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'psa-123'])
        ->assertOk()->assertSee('not configured')->assertDontSee('Open Evaluation Form');
});

test('verification requests are rate limited', function () {
    for ($i = 0; $i < 5; $i++) {
        $this->post(route('convention.evaluation.check'), ['psa_id' => 'unknown'])->assertOk();
    }
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'unknown'])->assertTooManyRequests();
});

test('a PSA ID is required', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    $this->post(route('convention.evaluation.check'), ['psa_id' => ''])->assertSessionHasErrors('psa_id');
});

test('attendees without a complete name cannot access evaluation or certificates', function () {
    $this->withoutMiddleware(Illuminate\Routing\Middleware\ThrottleRequests::class);
    ConventionAttendee::where('psa_id', 'psa-123')->update(['first_name' => null]);
    $this->post(route('convention.evaluation.check'), ['psa_id' => 'psa-123'])
        ->assertOk()->assertSee('complete your registration details')->assertDontSee('Open Evaluation Form');
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => 'psa-123'])->assertForbidden();
    $this->assertDatabaseCount('convention_certificate_downloads', 0);
});
