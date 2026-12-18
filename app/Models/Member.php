<?php

namespace App\Models;

use Database\Factories\MemberFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'member_id_no', 'source_old_id', 'first_name', 'middle_name', 'last_name', 'suffix', 'gender',
    'prc_license_no', 'prc_license_expires_at', 'professional_title', 'specialty',
    'official_email', 'phone', 'mobile', 'address_line_1', 'address_line_2', 'city',
    'province', 'postal_code', 'country', 'chapter_id', 'membership_type_id',
    'membership_status', 'fellow_details', 'cme_units', 'balance', 'source_status',
    'profile_version', 'source_computed', 'source_synced_at',
])]
class Member extends Model
{
    /** @use HasFactory<MemberFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'prc_license_expires_at' => 'date',
            'cme_units' => 'decimal:2',
            'balance' => 'decimal:2',
            'source_computed' => 'array',
            'source_synced_at' => 'datetime',
        ];
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }

    public function chapter(): BelongsTo
    {
        return $this->belongsTo(Chapter::class);
    }

    public function membershipType(): BelongsTo
    {
        return $this->belongsTo(MembershipType::class);
    }

    public function hospitals(): HasMany
    {
        return $this->hasMany(MemberHospital::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(MemberPhoto::class);
    }

    public function approvedPhoto(): HasOne
    {
        return $this->hasOne(MemberPhoto::class)->whereNotNull('approved_at')->latestOfMany('version');
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(MemberChangeRequest::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function displayName(): string
    {
        return trim(implode(' ', array_filter([$this->first_name, $this->middle_name, $this->last_name, $this->suffix])));
    }
}
