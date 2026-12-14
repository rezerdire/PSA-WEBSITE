<?php

namespace App\Models;

use Database\Factories\LeadershipCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LeadershipCategory extends Model
{
    /** @use HasFactory<LeadershipCategoryFactory> */
    use HasFactory;

    protected $fillable = ['leadership_term_id', 'name', 'sort_order'];

    public function term(): BelongsTo
    {
        return $this->belongsTo(LeadershipTerm::class, 'leadership_term_id');
    }

    public function officers(): HasMany
    {
        return $this->hasMany(LeadershipOfficer::class)->orderBy('sort_order');
    }
}
