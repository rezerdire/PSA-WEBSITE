<?php

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Models\ConventionAttendee;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

uses(RefreshDatabase::class);

function legacyAttemptCsv(string $rows): string
{
    $path = tempnam(sys_get_temp_dir(), 'attempts');
    file_put_contents($path, "id,psa_id,psa_id_normalized,attendee_name,action,status,failure_stage,created_at,updated_at\n".$rows);

    return $path;
}

test('legacy attempts import idempotently without linking or changing attendees', function () {
    $path = legacyAttemptCsv("1,1,0001,Sample Person,download,prepared,NULL,2026-12-03 11:53:52,2026-12-03 11:53:52\n2,missing,missing,Another Person,preview,requested,NULL,2026-12-04 09:00:00,2026-12-04 09:00:00\n");
    try {
        $this->artisan('convention:import-certificate-attempts', ['file' => $path])->assertSuccessful();
        $this->artisan('convention:import-certificate-attempts', ['file' => $path])->assertSuccessful();
        $this->assertDatabaseCount('legacy_certificate_attempts', 2);
        $this->assertDatabaseHas('legacy_certificate_attempts', ['legacy_id' => 1, 'psa_id' => '1', 'psa_id_normalized' => '0001', 'action' => 'download', 'status' => 'prepared', 'source_created_at' => '2026-12-03 11:53:52', 'failure_stage' => null]);
        $this->assertDatabaseCount('convention_attendees', 0);
        $this->assertDatabaseCount('convention_certificate_downloads', 0);
    } finally {
        unlink($path);
    }
});

test('certificate attempt rows without a PSA ID are skipped', function () {
    $path = legacyAttemptCsv("1,1,0001,Sample Person,download,prepared,NULL,2026-12-03 11:53:52,2026-12-03 11:53:52\n2,,,Missing ID,download,prepared,NULL,2026-12-03 11:54:00,2026-12-03 11:54:00\n");
    try {
        $this->artisan('convention:import-certificate-attempts', ['file' => $path])
            ->expectsOutputToContain('1 skipped')
            ->assertSuccessful();

        $this->assertDatabaseCount('legacy_certificate_attempts', 1);
        $this->assertDatabaseHas('legacy_certificate_attempts', ['legacy_id' => 1]);
    } finally {
        unlink($path);
    }
});

test('conflicting existing attempt IDs roll back the import', function () {
    $path = legacyAttemptCsv("1,1,0001,Sample Person,download,prepared,NULL,2026-12-03 11:53:52,2026-12-03 11:53:52\n");
    try {
        $this->artisan('convention:import-certificate-attempts', ['file' => $path])->assertSuccessful();
        file_put_contents($path, "id,psa_id,psa_id_normalized,attendee_name,action,status,failure_stage,created_at,updated_at\n2,2,0002,New Person,preview,prepared,NULL,2026-12-04 09:00:00,2026-12-04 09:00:00\n1,1,0001,Changed Person,download,prepared,NULL,2026-12-03 11:53:52,2026-12-03 11:53:52\n");
        $this->artisan('convention:import-certificate-attempts', ['file' => $path])->assertFailed();
        $this->assertDatabaseCount('legacy_certificate_attempts', 1);
        $this->assertDatabaseHas('legacy_certificate_attempts', ['legacy_id' => 1, 'attendee_name' => 'Sample Person']);
    } finally {
        unlink($path);
    }
});

test('legacy attempts are visible from convention attendees and retain recorded times', function () {
    $attendee = ConventionAttendee::create(['psa_id' => '0001', 'record_type' => 'member', 'first_name' => 'Sample', 'last_name' => 'Person']);
    DB::table('legacy_certificate_attempts')->insert(['legacy_id' => 1, 'psa_id' => '0001', 'psa_id_normalized' => '0001', 'attendee_name' => 'Sample Person', 'action' => 'download', 'status' => 'prepared', 'failure_stage' => null, 'source_created_at' => '2026-12-03 11:53:52', 'source_updated_at' => '2026-12-03 11:53:52']);
    $history = route('filament.admin.resources.convention-attendees.index');
    $this->get($history)->assertRedirect(route('filament.admin.auth.login'));
    $response = $this->actingAs(User::factory()->create())->get($history)
        ->assertOk()->assertSee('Sample')->assertSee('Person');
    expect($response->headers->get('Cache-Control'))->toContain('private')->toContain('no-store');

    Filament::setCurrentPanel(Filament::getPanel('admin'));
    Livewire::test(ManageConventionAttendees::class)
        ->callAction(TestAction::make('viewDownloadAttempts')->table($attendee))
        ->assertHasNoActionErrors();
});

test('legacy attempts can be filtered from convention attendees', function () {
    $download = ConventionAttendee::create(['psa_id' => '0001', 'record_type' => 'member', 'first_name' => 'Sample', 'last_name' => 'Person']);
    $preview = ConventionAttendee::create(['psa_id' => '0002', 'record_type' => 'member', 'first_name' => 'Other', 'last_name' => 'Person']);
    DB::table('legacy_certificate_attempts')->insert([
        ['legacy_id' => 1, 'psa_id' => '1', 'psa_id_normalized' => '0001', 'attendee_name' => 'Sample Person', 'action' => 'download', 'status' => 'failed', 'failure_stage' => 'verification', 'source_created_at' => '2026-12-03 11:53:52', 'source_updated_at' => '2026-12-03 11:53:52'],
        ['legacy_id' => 2, 'psa_id' => '2', 'psa_id_normalized' => '0002', 'attendee_name' => 'Other Person', 'action' => 'preview', 'status' => 'requested', 'failure_stage' => null, 'source_created_at' => '2026-12-04 09:00:00', 'source_updated_at' => '2026-12-04 09:00:00'],
    ]);
    $this->actingAs(User::factory()->create());
    Filament::setCurrentPanel(Filament::getPanel('admin'));

    Livewire::test(ManageConventionAttendees::class)
        ->filterTable('failed_attempts')
        ->assertCanSeeTableRecords([$download])
        ->assertCanNotSeeTableRecords([$preview]);
});
