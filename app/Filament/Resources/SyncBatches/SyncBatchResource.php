<?php

namespace App\Filament\Resources\SyncBatches;

use App\Filament\Resources\SyncBatches\Pages\ListSyncBatches;
use App\Filament\Resources\SyncBatches\Schemas\SyncBatchForm;
use App\Filament\Resources\SyncBatches\Tables\SyncBatchesTable;
use App\Models\SyncBatch;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class SyncBatchResource extends Resource
{
    protected static ?string $model = SyncBatch::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowPathRoundedSquare;

    protected static UnitEnum|string|null $navigationGroup = 'Data management';

    protected static ?string $navigationLabel = 'Synchronization';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('viewAny', SyncBatch::class) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return SyncBatchForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return SyncBatchesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return ['index' => ListSyncBatches::route('/')];
    }
}
