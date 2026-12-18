<?php

namespace App\Filament\Resources\AnnualAttendees;

use App\Filament\Resources\AnnualAttendees\Pages\ManageAnnualAttendees;
use App\Filament\Resources\ConventionAttendees\ConventionAttendeeResource;

class AnnualAttendeeResource extends ConventionAttendeeResource
{
    protected static ?string $navigationLabel = 'Annual Attendees 2026';

    public static function conventionKey(): string
    {
        return 'annual-2026';
    }

    public static function conventionLabel(): string
    {
        return 'Annual Attendees 2026';
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAnnualAttendees::route('/'),
        ];
    }
}
