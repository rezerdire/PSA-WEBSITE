<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'category', 'description', 'event_date', 'deadline', 'location', 'cta_label', 'cta_url', 'poster_path', 'poster_display_path', 'poster_alt', 'poster_width', 'poster_height', 'video_path', 'video_poster_path', 'video_poster_display_path', 'video_alt', 'video_width', 'video_height', 'is_featured', 'sort_order', 'status'])]
class Event extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'deadline' => 'date',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
            'video_width' => 'integer',
            'video_height' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
