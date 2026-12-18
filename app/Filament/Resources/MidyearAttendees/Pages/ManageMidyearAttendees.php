<?php

namespace App\Filament\Resources\MidyearAttendees\Pages;

use App\Filament\Resources\ConventionAttendees\Pages\ManageConventionAttendees;
use App\Filament\Resources\MidyearAttendees\MidyearAttendeeResource;

class ManageMidyearAttendees extends ManageConventionAttendees
{
    protected static string $resource = MidyearAttendeeResource::class;
}
