<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegacyCertificateAttempt extends Model
{
    protected $primaryKey = 'legacy_id';

    public $timestamps = false;
}
