<?php

namespace App\Models;

use Database\Factories\LeadershipTermFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadershipTerm extends Model
{
    /** @use HasFactory<LeadershipTermFactory> */
    use HasFactory;

    protected $fillable = ['name', 'starts_at', 'ends_at', 'status', 'published_at'];

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'ends_at' => 'date',
            'published_at' => 'datetime',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(LeadershipCategory::class)->orderBy('sort_order');
    }

    public function officers(): HasMany
    {
        return $this->hasMany(LeadershipOfficer::class)->orderBy('sort_order');
    }

    public function chapterPresidents(): HasMany
    {
        return $this->hasMany(ChapterPresident::class)->orderBy('region')->orderBy('sort_order');
    }

    public function scopePublished(Builder $query): void
    {
        $query->where('status', 'published');
    }
}
