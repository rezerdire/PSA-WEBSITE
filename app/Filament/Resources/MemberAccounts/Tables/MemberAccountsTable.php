<?php

namespace App\Filament\Resources\MemberAccounts\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MemberAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('member.member_id_no')->label('PSA ID')->searchable()->sortable(),
            TextColumn::make('member.first_name')->label('First name')->searchable(),
            TextColumn::make('member.last_name')->label('Last name')->searchable()->sortable(),
            TextColumn::make('email')->searchable(),
            TextColumn::make('email_verified_at')->label('Email verified')->dateTime(),
            TextColumn::make('account_status')->badge(),
        ])->recordActions([EditAction::make()])->paginated([25, 50, 100]);
    }
}
