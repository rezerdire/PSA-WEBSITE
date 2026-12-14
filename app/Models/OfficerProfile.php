<?php

namespace App\Models;

use Database\Factories\OfficerProfileFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class OfficerProfile extends Model
{
    /** @use HasFactory<OfficerProfileFactory> */
    use HasFactory;

    protected $fillable = [
        'full_name',
        'credentials',
        'specialization',
        'affiliation',
        'biography',
        'education_and_training',
        'professional_experience',
        'certifications',
        'awards',
        'publications',
        'memberships',
        'photo_path',
        'cv_path',
        'is_visible',
        'cv_is_visible',
        'education_is_visible',
        'experience_is_visible',
        'certifications_are_visible',
        'awards_are_visible',
        'publications_are_visible',
        'memberships_are_visible',
    ];

    protected function casts(): array
    {
        return [
            'education_and_training' => 'array',
            'professional_experience' => 'array',
            'certifications' => 'array',
            'awards' => 'array',
            'publications' => 'array',
            'memberships' => 'array',
            'is_visible' => 'boolean',
            'cv_is_visible' => 'boolean',
            'education_is_visible' => 'boolean',
            'experience_is_visible' => 'boolean',
            'certifications_are_visible' => 'boolean',
            'awards_are_visible' => 'boolean',
            'publications_are_visible' => 'boolean',
            'memberships_are_visible' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (self $profile): void {
            if ($profile->isDirty('photo_path') && filled($profile->getOriginal('photo_path'))) {
                Storage::disk('public')->delete($profile->getOriginal('photo_path'));
            }

            if ($profile->isDirty('cv_path') && filled($profile->getOriginal('cv_path'))) {
                Storage::disk('local')->delete($profile->getOriginal('cv_path'));
            }
        });

        static::deleting(function (self $profile): void {
            if (filled($profile->photo_path)) {
                Storage::disk('public')->delete($profile->photo_path);
            }

            if (filled($profile->cv_path)) {
                Storage::disk('local')->delete($profile->cv_path);
            }
        });
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(LeadershipOfficer::class);
    }
}
