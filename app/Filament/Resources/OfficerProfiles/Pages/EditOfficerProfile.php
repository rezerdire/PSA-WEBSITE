<?php

namespace App\Filament\Resources\OfficerProfiles\Pages;

use App\Filament\Resources\OfficerProfiles\OfficerProfileResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOfficerProfile extends EditRecord
{
    protected static string $resource = OfficerProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
