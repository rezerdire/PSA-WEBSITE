<?php

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->admin = User::factory()->create();
    $this->attendee = ConventionAttendee::create(['psa_id' => 'psa-123', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
});

test('certificate activity is available from convention attendees', function () {
    $url = route('filament.admin.resources.convention-attendees.index');
    $this->get($url)->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create())->get($url)->assertOk();
});

test('administrators can view certificate activity from an attendee row', function () {
    ConventionCertificateDownload::create(['convention_attendee_id' => $this->attendee->id, 'created_at' => now()]);
    $this->actingAs($this->admin);

    Livewire::test(ManageConventionAttendees::class)
        ->assertActionExists(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->callAction(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->assertHasNoActionErrors();
});

test('administrators can download a verified certificate and record it', function () {
    config(['convention.evaluation_responses_csv_url' => 'https://sheets.example.test/responses']);
    Http::preventStrayRequests();
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nPSA-123\n")]);
    $this->actingAs($this->admin);

    Livewire::test(ManageConventionAttendees::class)
        ->mountAction(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->callAction('certificate')
        ->assertFileDownloaded();
    $this->assertDatabaseHas('convention_certificate_downloads', ['convention_attendee_id' => $this->attendee->id]);
});

test('incomplete names and unverified responses cannot produce certificates', function () {
    config(['convention.evaluation_responses_csv_url' => 'https://sheets.example.test/responses']);
    Http::preventStrayRequests();
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\nother\n")]);
    $this->actingAs($this->admin);
    $this->attendee->update(['first_name' => null]);

    Livewire::test(ManageConventionAttendees::class)
        ->mountAction(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->assertActionHidden('certificate');

    $this->attendee->update(['first_name' => 'Alex']);
    Livewire::test(ManageConventionAttendees::class)
        ->mountAction(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->callAction('certificate')
        ->assertNoFileDownloaded();
    $this->assertDatabaseCount('convention_certificate_downloads', 0);
});

test('an unavailable response sheet does not issue a certificate', function () {
    config(['convention.evaluation_responses_csv_url' => 'https://sheets.example.test/responses']);
    Http::preventStrayRequests();
    Http::fake(['sheets.example.test/*' => Http::response('Unavailable', 503)]);
    $this->actingAs($this->admin);

    Livewire::test(ManageConventionAttendees::class)
        ->mountAction(TestAction::make('viewDownloadAttempts')->table($this->attendee))
        ->callAction('certificate')
        ->assertNoFileDownloaded();
    $this->assertDatabaseCount('convention_certificate_downloads', 0);
});
