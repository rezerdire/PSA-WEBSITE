<?php

namespace App\Models;

use Database\Factories\SyncBatchFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['direction', 'status', 'initiated_by', 'source_reference', 'acknowledgement_reference', 'metadata', 'confirmed_at'])]
class SyncBatch extends Model
{
    /** @use HasFactory<SyncBatchFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['metadata' => 'array', 'confirmed_at' => 'datetime'];
    }

    public function initiatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(SyncBatchItem::class);
    }
}
