<?php

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Models\ConventionAttendee;
use App\Models\ConventionCertificateDownload;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->attendee = ConventionAttendee::create(['psa_id' => 'psa-123', 'record_type' => 'member', 'first_name' => 'Alex', 'last_name' => 'Example']);
    $this->admin = User::factory()->create();
});

test('attendee management is available to authenticated users', function () {
    $url = route('filament.admin.resources.convention-attendees.index');
    $this->get($url)->assertRedirect('/admin/login');
    $this->actingAs(User::factory()->create())->get($url)->assertOk();
});

test('administrators can access the edit action without losing history', function () {
    $this->actingAs($this->admin);
    ConventionCertificateDownload::create(['convention_attendee_id' => $this->attendee->id, 'created_at' => now()]);

    Livewire::test(ManageConventionAttendees::class)
        ->assertActionExists(TestAction::make('edit')->table($this->attendee));

    $this->assertDatabaseHas('convention_attendees', ['id' => $this->attendee->id, 'psa_id' => 'psa-123']);
    $this->assertDatabaseCount('convention_certificate_downloads', 1);
});

test('attendee records with history expose edit and view actions', function () {
    $this->actingAs($this->admin);
    ConventionCertificateDownload::create(['convention_attendee_id' => $this->attendee->id, 'created_at' => now()]);

    Livewire::test(ManageConventionAttendees::class)
        ->assertActionExists(TestAction::make('edit')->table($this->attendee))
        ->assertActionExists(TestAction::make('viewDownloadAttempts')->table($this->attendee));

    $this->assertDatabaseHas('convention_attendees', ['id' => $this->attendee->id]);
});

test('administrators can import attendee CSV files from the resource page', function () {
    $this->actingAs($this->admin);
    Storage::fake('local');

    Livewire::test(ManageConventionAttendees::class)
        ->callAction(TestAction::make('import')->table(), data: [
            'type' => 'member',
            'file' => UploadedFile::fake()->createWithContent(
                'attendees.csv',
                "member_id_no,mem_first_name,mem_last_name\nPSA-456,Sam,Visitor\n",
            ),
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('convention_attendees', [
        'psa_id' => 'psa-456',
        'record_type' => 'member',
        'first_name' => 'Sam',
        'last_name' => 'Visitor',
    ]);
});

test('administrators can import master lists and certificate attempts from the resource page', function () {
    $this->actingAs($this->admin);
    Storage::fake('local');

    Livewire::test(ManageConventionAttendees::class)
        ->callAction(TestAction::make('import')->table(), data: [
            'type' => 'auto',
            'file' => UploadedFile::fake()->createWithContent(
                'master_lists.csv',
                "id,member_id_no,record_type,first_name,last_name,middle_name,payment_ref_no,created_at,updated_at,vip_name,vip_role\n1,4798,member,Alyssa,Albano-Ursos,D.,G260000456,,,,
",
            ),
        ])
        ->assertHasNoActionErrors();

    Livewire::test(ManageConventionAttendees::class)
        ->callAction(TestAction::make('import')->table(), data: [
            'type' => 'auto',
            'file' => UploadedFile::fake()->createWithContent(
                'certificate_attempts.csv',
                "id,psa_id,psa_id_normalized,attendee_name,action,status,failure_stage,created_at,updated_at\n1,4798,4798,Alyssa Albano-Ursos,download,prepared,NULL,2026-12-03 11:53:52,2026-12-03 11:53:55\n",
            ),
        ])
        ->assertHasNoActionErrors();

    $this->assertDatabaseHas('convention_attendees', ['psa_id' => '4798', 'first_name' => 'Alyssa']);
    $this->assertDatabaseHas('legacy_certificate_attempts', ['legacy_id' => 1, 'psa_id_normalized' => '4798']);
});
