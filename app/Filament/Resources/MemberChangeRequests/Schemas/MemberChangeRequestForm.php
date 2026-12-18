<?php

namespace App\Filament\Resources\MemberChangeRequests\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class MemberChangeRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Textarea::make('reviewer_reason')->label('Reviewer notes')->columnSpanFull(),
        ]);
    }
}
