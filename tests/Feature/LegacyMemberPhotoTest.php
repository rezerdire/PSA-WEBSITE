<?php

use App\Models\Member;
use App\Services\LegacyMemberPhotoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('legacy mem_pic payloads are normalized for web storage and exported in the SSMS csv contract', function (): void {
    Storage::fake('local');
    $member = Member::factory()->create(['member_id_no' => '0001']);
    $source = UploadedFile::fake()->image('legacy.jpg', 1200, 800);

    $service = app(LegacyMemberPhotoService::class);
    $photo = $service->import($member, '0x'.strtoupper(bin2hex($source->get())));

    expect($photo)->not->toBeNull()
        ->and($photo->mime_type)->toBe('image/jpeg')
        ->and($photo->width)->toBe(512)
        ->and($photo->height)->toBe(512);

    Storage::disk('local')->assertExists($photo->path);

    $output = tempnam(sys_get_temp_dir(), 'mem-pics-');
    expect($output)->not->toBeFalse();

    try {
        expect($service->exportCsv($output))->toBe(1);
        $handle = fopen($output, 'rb');
        $header = fgetcsv($handle);
        $row = fgetcsv($handle);
        fclose($handle);

        expect($header)->toBe(['member_id_no', 'mem_pic'])
            ->and($row[0])->toBe('0001')
            ->and(str_starts_with($row[1], '0x'))->toBeTrue()
            ->and(@getimagesizefromstring(hex2bin(substr($row[1], 2))))->not->toBeFalse();
    } finally {
        @unlink($output);
    }
});

test('invalid legacy photo payloads are skipped safely', function (): void {
    $member = Member::factory()->create();

    expect(app(LegacyMemberPhotoService::class)->import($member, '0xnot-an-image'))->toBeNull();
});
test('selected profile framing is stored as a square portrait without head cropping', function (): void {
    $source = UploadedFile::fake()->image('portrait.jpg', 800, 1200);

    $normalized = app(LegacyMemberPhotoService::class)->normalizeImage($source->get(), [
        'x' => 50,
        'y' => 20,
        'zoom' => 1.5,
    ]);

    expect($normalized)->not->toBeNull()
        ->and($normalized['width'])->toBe(512)
        ->and($normalized['height'])->toBe(512)
        ->and(@getimagesizefromstring($normalized['contents']))->not->toBeFalse();
});
