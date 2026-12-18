<?php

namespace App\Filament\Resources\MemberChangeRequests\Pages;

use App\Filament\Resources\MemberChangeRequests\MemberChangeRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMemberChangeRequests extends ListRecords
{
    protected static string $resource = MemberChangeRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
