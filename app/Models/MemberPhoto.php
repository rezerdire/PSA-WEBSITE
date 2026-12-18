<?php

namespace App\Models;

use Database\Factories\MemberPhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['member_id', 'disk', 'path', 'original_name', 'mime_type', 'size', 'width', 'height', 'version', 'uploaded_by', 'approved_at'])]
class MemberPhoto extends Model
{
    /** @use HasFactory<MemberPhotoFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['approved_at' => 'datetime'];
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
