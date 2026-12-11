<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

test('legacy member and nonmember files import without deleting existing attendees', function () {
    $member = tempnam(sys_get_temp_dir(), 'psa');
    $nonmember = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($member, "member_id_no,mem_first_name,mem_last_name,mem_middle_name,payment_ref_no\n PSA-123 ,Alex,Example,NULL,REF-1\n");
        file_put_contents($nonmember, "nm_id_no,nm_first_name,nm_last_name,nm_middle_name,payment_ref_no\nPSA-456,Sam,Visitor,,\n");
        $this->artisan('convention:import-attendees', ['file' => $member])->assertSuccessful();
        $this->artisan('convention:import-attendees', ['file' => $nonmember, '--type' => 'nonmember'])->assertSuccessful();
        expect(DB::table('convention_attendees')->where('psa_id', 'psa-123')->value('middle_name'))->toBeNull();
        expect(DB::table('convention_attendees')->where('psa_id', 'psa-456')->value('first_name'))->toBe('Sam');
    } finally {
        unlink($member);
        unlink($nonmember);
    }
});

test('rows without PSA IDs are skipped while valid rows import', function () {
    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "member_id_no,mem_first_name,mem_last_name\nPSA-1,Alex,Example\n,Sam,Visitor\n");
        $this->artisan('convention:import-attendees', ['file' => $file])
            ->expectsOutputToContain('Skipped 1 rows without a PSA ID.')
            ->assertSuccessful();
        expect(DB::table('convention_attendees')->count())->toBe(1);
    } finally {
        unlink($file);
    }
});

test('an explicitly requested skip ignores missing names but imports complete records', function () {
    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "member_id_no,mem_first_name,mem_last_name\nPSA-1,Alex,Example\nPSA-2,,\n");
        $this->artisan('convention:import-attendees', ['file' => $file, '--skip-incomplete' => true])
            ->expectsOutputToContain('Skipped 1 rows')
            ->assertSuccessful();
        expect(DB::table('convention_attendees')->count())->toBe(1);
    } finally {
        unlink($file);
    }
});

test('duplicate IDs in one import use the last row', function () {
    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "nm_id_no,nm_first_name,nm_last_name\nPSA-1,Alex,Example\npsa-1,Sam,Visitor\n");
        $this->artisan('convention:import-attendees', ['file' => $file, '--type' => 'nonmember'])
            ->assertSuccessful();

        $this->assertDatabaseCount('convention_attendees', 1);
        $this->assertDatabaseHas('convention_attendees', ['psa_id' => 'psa-1', 'first_name' => 'Sam', 'last_name' => 'Visitor']);
    } finally {
        unlink($file);
    }
});

test('reimport overwrites existing attendee data by PSA ID', function () {
    DB::table('convention_attendees')->insert([
        'psa_id' => 'psa-1',
        'record_type' => 'member',
        'first_name' => 'Old',
        'middle_name' => 'Original',
        'last_name' => 'Name',
        'payment_ref_no' => 'OLD-REF',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "nm_id_no,nm_first_name,nm_last_name,nm_middle_name,payment_ref_no\nPSA-1,New,Person,Updated,NEW-REF\n");
        $this->artisan('convention:import-attendees', ['file' => $file, '--type' => 'nonmember'])->assertSuccessful();

        $this->assertDatabaseHas('convention_attendees', [
            'psa_id' => 'psa-1',
            'record_type' => 'nonmember',
            'first_name' => 'New',
            'middle_name' => 'Updated',
            'last_name' => 'Person',
            'payment_ref_no' => 'NEW-REF',
        ]);
    } finally {
        unlink($file);
    }
});

test('missing names in a reimport overwrite existing names', function () {
    $file = tempnam(sys_get_temp_dir(), 'psa');
    try {
        file_put_contents($file, "member_id_no,mem_first_name,mem_last_name\nPSA-1,,\n");
        $this->artisan('convention:import-attendees', ['file' => $file])->assertSuccessful();
        $this->assertDatabaseHas('convention_attendees', ['psa_id' => 'psa-1', 'first_name' => null, 'last_name' => null]);
        DB::table('convention_attendees')->where('psa_id', 'psa-1')->update(['first_name' => 'Alex', 'last_name' => 'Example']);
        $this->artisan('convention:import-attendees', ['file' => $file])->assertSuccessful();
        $this->assertDatabaseHas('convention_attendees', ['psa_id' => 'psa-1', 'first_name' => null, 'last_name' => null]);
    } finally {
        unlink($file);
    }
});

test('master list CSVs import automatically by their legacy headers', function () {
    $file = tempnam(sys_get_temp_dir(), 'master-list');
    try {
        file_put_contents($file, "id,psa_id,record_type,first_name,last_name,middle_name,payment_ref_no,created_at,updated_at,vip_name,vip_role\n1,4798,member,Alyssa,Albano-Ursos,D.,G260000456,,,,\n");
        $this->artisan('convention:import-attendees', ['file' => $file])->assertSuccessful();

        $this->assertDatabaseHas('convention_attendees', [
            'psa_id' => '4798',
            'record_type' => 'member',
            'first_name' => 'Alyssa',
            'middle_name' => 'D.',
            'last_name' => 'Albano-Ursos',
            'payment_ref_no' => 'G260000456',
        ]);
    } finally {
        unlink($file);
    }
});
