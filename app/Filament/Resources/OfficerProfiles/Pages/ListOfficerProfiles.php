<?php

namespace App\Filament\Resources\OfficerProfiles\Pages;

use App\Filament\Resources\OfficerProfiles\OfficerProfileResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOfficerProfiles extends ListRecords
{
    protected static string $resource = OfficerProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
