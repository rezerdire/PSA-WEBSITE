<?php

namespace App\Filament\Resources\AnnualAttendees\Pages;

use App\Filament\Resources\AnnualAttendees\AnnualAttendeeResource;
use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;

class ManageAnnualAttendees extends ManageConventionAttendees
{
    protected static string $resource = AnnualAttendeeResource::class;
}
