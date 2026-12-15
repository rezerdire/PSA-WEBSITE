<?php

namespace App\Filament\Resources\OfficerProfiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class OfficerProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Photo')
                    ->disk('public')
                    ->circular()
                    ->imageSize(48)
                    ->checkFileExistence(false),
                TextColumn::make('full_name')->searchable()->sortable(),
                TextColumn::make('credentials')->toggleable(),
                TextColumn::make('specialization')->searchable()->toggleable(),
                TextColumn::make('affiliation')->searchable()->toggleable(),
                ToggleColumn::make('is_visible')->label('Published'),
                TextColumn::make('appointments_count')->counts('appointments')->label('Appointments'),
            ])
            ->filters([])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('full_name')
            ->paginated([20, 50, 100]);
    }
}
