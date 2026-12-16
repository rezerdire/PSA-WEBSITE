<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ConventionAttendee extends Model
{
    protected $fillable = ['convention_key', 'psa_id', 'record_type', 'first_name', 'middle_name', 'last_name', 'payment_ref_no'];

    public function certificateDownloads(): HasMany
    {
        return $this->hasMany(ConventionCertificateDownload::class);
    }

    public function legacyCertificateAttempts(): HasMany
    {
        return $this->hasMany(LegacyCertificateAttempt::class, 'psa_id_normalized', 'psa_id');
    }
}
