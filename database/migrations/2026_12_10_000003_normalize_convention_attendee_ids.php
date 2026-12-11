<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function (): void {
            DB::table('convention_attendees')->orderBy('id')->chunkById(200, function ($attendees): void {
                foreach ($attendees as $attendee) {
                    if (preg_match('/^[0-9]{1,3}$/D', $attendee->psa_id) !== 1) {
                        continue;
                    }
                    $normalized = str_pad($attendee->psa_id, 4, '0', STR_PAD_LEFT);
                    if (DB::table('convention_attendees')->where('psa_id', $normalized)->where('id', '!=', $attendee->id)->exists()) {
                        throw new RuntimeException('Cannot normalize PSA IDs: conflicting attendee identifiers must be resolved first.');
                    }
                    DB::table('convention_attendees')->where('id', $attendee->id)->update(['psa_id' => $normalized]);
                }
            });
        });
    }

    public function down(): void
    {
        throw new RuntimeException('PSA ID normalization cannot be automatically reversed.');
    }
};
