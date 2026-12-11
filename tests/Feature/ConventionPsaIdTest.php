<?php

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Models\ConventionAttendee;
use App\Models\User;
use App\Support\PsaId;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('numeric IDs are padded to at least four digits without changing other IDs', function () {
    expect(PsaId::normalize('1'))->toBe('0001')
        ->and(PsaId::normalize('0001'))->toBe('0001')
        ->and(PsaId::normalize('12345'))->toBe('12345')
        ->and(PsaId::normalize(' PSA-1 '))->toBe('psa-1');
});

test('short numeric IDs verify against padded registrations and unpadded response sheets', function () {
    $this->withSession(['_token' => 'test-token'])->withHeader('X-CSRF-TOKEN', 'test-token');
    config(['convention.evaluation_form_url' => 'https://forms.example.test/evaluation', 'convention.evaluation_responses_csv_url' => 'https://sheets.example.test/responses']);
    Http::preventStrayRequests();
    Http::fake(['sheets.example.test/*' => Http::response("PSA ID\n1\n")]);
    ConventionAttendee::create(['psa_id' => '0001', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);

    $this->post(route('convention.evaluation.check'), ['psa_id' => '1'])->assertOk()->assertSee('Download certificate');
    $this->post(route('convention.evaluation.certificate'), ['psa_id' => '1'])->assertOk()->assertHeader('content-type', 'application/pdf');
});

test('administrator input prevents equivalent numeric IDs from being duplicated', function () {
    $this->withSession(['_token' => 'test-token'])->withHeader('X-CSRF-TOKEN', 'test-token');
    $admin = User::factory()->create();
    ConventionAttendee::create(['psa_id' => '0001', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
    $this->actingAs($admin);
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::test(ManageConventionAttendees::class)->callAction(TestAction::make('create')->table(), data: ['psa_id' => '1', 'record_type' => 'member', 'first_name' => 'Sam', 'last_name' => 'Example'])
        ->assertHasActionErrors(['psa_id']);
    $this->assertDatabaseCount('convention_attendees', 1);
});

test('CSV imports pad numeric IDs and reject equivalent duplicate IDs', function () {
    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "member_id_no,mem_first_name,mem_last_name\n1,Alex,Example\n");
        $this->artisan('convention:import-attendees', ['file' => $file])->assertSuccessful();
        $this->assertDatabaseHas('convention_attendees', ['psa_id' => '0001']);
        file_put_contents($file, "member_id_no,mem_first_name,mem_last_name\n1,Alex,Example\n0001,Sam,Example\n");
        $this->artisan('convention:import-attendees', ['file' => $file])->assertFailed();
        $this->assertDatabaseCount('convention_attendees', 1);
    } finally {
        unlink($file);
    }
});

test('existing ID normalization rolls back on a collision', function () {
    ConventionAttendee::create(['psa_id' => '1', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
    ConventionAttendee::create(['psa_id' => '0001', 'record_type' => 'nonmember', 'first_name' => 'Sam', 'last_name' => 'Example']);
    $migration = require database_path('migrations/2026_12_10_000003_normalize_convention_attendee_ids.php');
    try {
        $migration->up();
        $this->fail('A normalized ID collision must stop the migration.');
    } catch (RuntimeException $exception) {
        expect($exception->getMessage())->toContain('conflicting attendee identifiers');
    }
    $this->assertDatabaseHas('convention_attendees', ['psa_id' => '1']);
    $this->assertDatabaseHas('convention_attendees', ['psa_id' => '0001']);
});

test('existing short IDs are normalized without replacing attendee records', function () {
    $attendee = ConventionAttendee::create(['psa_id' => '1', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
    $migration = require database_path('migrations/2026_12_10_000003_normalize_convention_attendee_ids.php');
    $migration->up();
    $this->assertDatabaseHas('convention_attendees', ['id' => $attendee->id, 'psa_id' => '0001']);
});
