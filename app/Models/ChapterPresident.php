<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['leadership_term_id', 'region', 'chapter_name', 'president_name', 'photo_path', 'is_regional_lead', 'is_published', 'sort_order'])]
class ChapterPresident extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_regional_lead' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function leadershipTerm(): BelongsTo
    {
        return $this->belongsTo(LeadershipTerm::class);
    }
}
