<?php

namespace App\Filament\Resources\MidyearAttendees;

use App\Filament\Resources\ConventionAttendees\ConventionAttendeeResource;
use App\Filament\Resources\MidyearAttendees\Pages\ManageMidyearAttendees;
use Filament\Actions\CreateAction;

class MidyearAttendeeResource extends ConventionAttendeeResource
{
    protected static ?string $navigationLabel = 'Midyear Attendees 2026';

    public static function conventionKey(): string
    {
        return 'midyear-2026';
    }

    public static function conventionLabel(): string
    {
        return 'Midyear Attendees 2026';
    }

    public static function tableHeaderActions(): array
    {
        return [CreateAction::make(), static::midyearImportAction()];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMidyearAttendees::route('/'),
        ];
    }
}
