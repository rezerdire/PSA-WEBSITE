<?php

namespace App\Models;

use Database\Factories\SyncBatchItemFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['sync_batch_id', 'member_change_request_item_id', 'member_id', 'entity_type', 'entity_id', 'stable_identity', 'field_name', 'old_value', 'new_value', 'status', 'result_code', 'result_message', 'acknowledged_at'])]
class SyncBatchItem extends Model
{
    /** @use HasFactory<SyncBatchItemFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['acknowledged_at' => 'datetime'];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(SyncBatch::class, 'sync_batch_id');
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function changeRequestItem(): BelongsTo
    {
        return $this->belongsTo(MemberChangeRequestItem::class);
    }
}
