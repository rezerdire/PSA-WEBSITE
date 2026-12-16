<?php

namespace App\Filament\Resources\LeadershipTerms;

use App\Filament\Resources\LeadershipTerms\Pages\EditLeadershipTerm;
use App\Filament\Resources\LeadershipTerms\Pages\ManageLeadershipTerms;
use App\Filament\Resources\LeadershipTerms\RelationManagers\CategoriesRelationManager;
use App\Filament\Resources\LeadershipTerms\RelationManagers\ChapterPresidentsRelationManager;
use App\Filament\Resources\LeadershipTerms\RelationManagers\OfficersRelationManager;
use App\Models\LeadershipTerm;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LeadershipTermResource extends Resource
{
    protected static ?string $model = LeadershipTerm::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $navigationLabel = 'Leadership terms';

    protected static string|\UnitEnum|null $navigationGroup = 'Leadership';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required()->maxLength(100),
                Select::make('status')
                    ->options([
                        'draft' => 'Draft',
                        'published' => 'Published',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->default('draft'),
                DatePicker::make('starts_at'),
                DatePicker::make('ends_at')->afterOrEqual('starts_at'),
                DateTimePicker::make('published_at'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('starts_at')->date()->sortable(),
                TextColumn::make('ends_at')->date()->sortable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('categories_count')->counts('categories')->label('Categories'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('starts_at', 'desc');
    }

    public static function getRelations(): array
    {
        return [
            CategoriesRelationManager::class,
            OfficersRelationManager::class,
            ChapterPresidentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLeadershipTerms::route('/'),
            'edit' => EditLeadershipTerm::route('/{record}/edit'),
        ];
    }
}
