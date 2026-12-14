<?php

namespace App\Filament\Resources\LeadershipTerms\Pages;

use App\Filament\Resources\LeadershipTerms\LeadershipTermResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageLeadershipTerms extends ManageRecords
{
    protected static string $resource = LeadershipTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
