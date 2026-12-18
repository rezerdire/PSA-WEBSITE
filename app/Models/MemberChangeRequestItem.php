<?php

namespace App\Models;

use Database\Factories\MemberChangeRequestItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['member_change_request_id', 'entity_type', 'entity_id', 'field_name', 'old_value', 'new_value', 'decision', 'rejection_reason'])]
class MemberChangeRequestItem extends Model
{
    /** @use HasFactory<MemberChangeRequestItemFactory> */
    use HasFactory;

    public function request(): BelongsTo
    {
        return $this->belongsTo(MemberChangeRequest::class, 'member_change_request_id');
    }

    public function syncBatchItems(): HasMany
    {
        return $this->hasMany(SyncBatchItem::class);
    }
}
