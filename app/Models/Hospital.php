<?php

namespace App\Models;

use Database\Factories\HospitalFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['legacy_key', 'name', 'address'])]
class Hospital extends Model
{
    /** @use HasFactory<HospitalFactory> */
    use HasFactory;

    public function memberAffiliations(): HasMany
    {
        return $this->hasMany(MemberHospital::class);
    }
}
