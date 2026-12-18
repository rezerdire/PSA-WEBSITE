<?php

namespace App\Filament\Resources\SyncBatches\Tables;

use App\Models\SyncBatch;
use Filament\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Storage;

class SyncBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('Batch')->sortable(),
                TextColumn::make('direction')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('items_count')->counts('items')->label('Items'),
                TextColumn::make('initiatedBy.name')->label('Initiated by'),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('confirmed_at')->dateTime(),
            ])
            ->filters([SelectFilter::make('status')->options(['draft' => 'Draft', 'exported' => 'Exported', 'synchronized' => 'Synchronized', 'failed' => 'Failed', 'conflict' => 'Conflict'])])
            ->recordActions([
                Action::make('download_export')
                    ->label('Download CSV')
                    ->visible(fn (SyncBatch $record): bool => $record->direction === 'outbound' && filled($record->source_reference) && Storage::disk('local')->exists($record->source_reference))
                    ->action(fn (SyncBatch $record) => response()->download(Storage::disk('local')->path($record->source_reference))),
            ])
            ->paginated([25, 50, 100]);
    }
}
