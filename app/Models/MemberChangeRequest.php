<?php

namespace App\Models;

use Database\Factories\MemberChangeRequestFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['member_id', 'submitted_by', 'status', 'reason', 'original_profile_version', 'reviewed_by', 'reviewer_reason', 'reviewed_at'])]
class MemberChangeRequest extends Model
{
    /** @use HasFactory<MemberChangeRequestFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(MemberChangeRequestItem::class);
    }
}
