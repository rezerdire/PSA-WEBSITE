<?php

namespace App\Models;

use App\Services\LeadershipStructure;
use Database\Factories\LeadershipOfficerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class LeadershipOfficer extends Model
{
    /** @use HasFactory<LeadershipOfficerFactory> */
    use HasFactory;

    protected $fillable = [
        'officer_profile_id',
        'leadership_term_id',
        'leadership_category_id',
        'parent_id',
        'position',
        'region',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return ['is_visible' => 'boolean', 'sort_order' => 'integer'];
    }

    protected static function booted(): void
    {
        static::saving(function (self $officer): void {
            app(LeadershipStructure::class)->validateOfficer($officer);
        });

        static::saved(function (self $officer): void {
            app(LeadershipStructure::class)->syncRegionalDirector($officer);
        });

        static::deleted(function (self $officer): void {
            if ($officer->region) {
                ChapterPresident::query()
                    ->where('leadership_term_id', $officer->leadership_term_id)
                    ->where('region', $officer->region)
                    ->where('is_regional_lead', true)
                    ->delete();
            }
        });
    }

    public function profile(): BelongsTo
    {
        return $this->belongsTo(OfficerProfile::class, 'officer_profile_id');
    }

    public function term(): BelongsTo
    {
        return $this->belongsTo(LeadershipTerm::class, 'leadership_term_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(LeadershipCategory::class, 'leadership_category_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->orderBy('sort_order');
    }

    /**
     * @return Collection<int, self>
     */
    public function descendants(): Collection
    {
        return app(LeadershipStructure::class)->descendants($this);
    }
}
