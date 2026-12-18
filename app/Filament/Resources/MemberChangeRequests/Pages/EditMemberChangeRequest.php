<?php

namespace App\Filament\Resources\MemberChangeRequests\Pages;

use App\Filament\Resources\MemberChangeRequests\MemberChangeRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMemberChangeRequest extends EditRecord
{
    protected static string $resource = MemberChangeRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
