<?php

namespace App\Filament\Resources\LeadershipTerms\Pages;

use App\Filament\Resources\LeadershipTerms\LeadershipTermResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditLeadershipTerm extends EditRecord
{
    protected static string $resource = LeadershipTermResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
