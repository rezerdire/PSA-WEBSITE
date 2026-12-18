<?php

namespace App\Models;

use Database\Factories\MemberHospitalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['member_id', 'hospital_id', 'legacy_identity_key', 'legacy_identity_verified_at', 'legacy_identity_verified_by', 'hospital_name', 'department', 'position', 'address', 'is_primary'])]
class MemberHospital extends Model
{
    /** @use HasFactory<MemberHospitalFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['legacy_identity_verified_at' => 'datetime', 'is_primary' => 'boolean'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function hospital(): BelongsTo
    {
        return $this->belongsTo(Hospital::class);
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'legacy_identity_verified_by');
    }
}
