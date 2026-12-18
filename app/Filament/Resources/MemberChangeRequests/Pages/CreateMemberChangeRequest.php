<?php

namespace App\Filament\Resources\MemberChangeRequests\Pages;

use App\Filament\Resources\MemberChangeRequests\MemberChangeRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMemberChangeRequest extends CreateRecord
{
    protected static string $resource = MemberChangeRequestResource::class;
}
