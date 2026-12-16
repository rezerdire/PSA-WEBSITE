<?php

namespace App\Filament\Resources\ChapterPresidents\Tables;

use App\Models\ChapterPresident;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChapterPresidentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Photo')
                    ->getStateUsing(fn (ChapterPresident $record): ?string => $record->photo_path
                        ? Storage::disk('public')->url($record->photo_path)
                        : null)
                    ->checkFileExistence(false)
                    ->circular()
                    ->imageSize(48),
                TextColumn::make('leadershipTerm.name')
                    ->label('Term')
                    ->badge()
                    ->sortable(),
                TextColumn::make('region')
                    ->formatStateUsing(fn (string $state): string => Str::upper($state))
                    ->badge()
                    ->sortable(),
                TextColumn::make('chapter_name')
                    ->label('Chapter')
                    ->formatStateUsing(fn (string $state): string => Str::upper($state))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('president_name')
                    ->label('President')
                    ->formatStateUsing(fn (string $state): string => Str::upper($state))
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_regional_lead')->label('Regional director')->boolean(),
                IconColumn::make('is_published')->label('Published')->boolean(),
                TextColumn::make('sort_order')->label('Order')->sortable(),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('region')
            ->paginated([20, 50, 100]);
    }
}
