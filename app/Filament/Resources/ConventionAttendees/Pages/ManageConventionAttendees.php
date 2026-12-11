<?php

namespace App\Filament\Resources\ConventionAttendees\Pages;

use App\Filament\Resources\ConventionAttendees\ConventionAttendeeResource;
use Filament\Resources\Pages\ManageRecords;

class ManageConventionAttendees extends ManageRecords
{
    protected static string $resource = ConventionAttendeeResource::class;

    public function getSubheading(): ?string
    {
        return 'Complete first and last names before issuing certificates. Downloads require a verified evaluation and are recorded in download history.';
    }
}
