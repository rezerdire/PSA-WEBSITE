<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ConventionCertificateDownload extends Model
{
    public $timestamps = false;

    protected $fillable = ['convention_attendee_id', 'download_source', 'created_at'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function attendee(): BelongsTo
    {
        return $this->belongsTo(ConventionAttendee::class, 'convention_attendee_id');
    }
}
