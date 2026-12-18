<?php

namespace App\Filament\Resources\MemberAccounts\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('email')->disabled(),
            TextInput::make('member.member_id_no')->label('PSA ID')->disabled(),
            Select::make('account_status')->options(['pending_activation' => 'Pending activation', 'active' => 'Active', 'suspended' => 'Suspended'])->required(),
        ])->columns(2);
    }
}
