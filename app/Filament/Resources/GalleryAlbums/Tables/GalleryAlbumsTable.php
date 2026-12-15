<?php

namespace App\Filament\Resources\GalleryAlbums\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class GalleryAlbumsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('event_date')->date()->sortable(),
                TextColumn::make('year')->sortable(),
                TextColumn::make('photos_count')->counts('photos')->label('Photos')->sortable(),
                ToggleColumn::make('status')
                    ->label('Published')
                    ->onColor('success')
                    ->offColor('gray')
                    ->getStateUsing(fn ($record): bool => $record->status === 'published')
                    ->updateStateUsing(function ($record, bool $state): void {
                        $record->update([
                            'status' => $state ? 'published' : 'draft',
                            'published_at' => $state ? now() : null,
                        ]);
                    }),
                TextColumn::make('sort_order')->sortable(),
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
            ]);
    }
}
