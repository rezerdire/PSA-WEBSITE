<?php

namespace App\Filament\Resources\OfficerProfiles\RelationManagers;

use App\Models\LeadershipCategory;
use App\Models\LeadershipOfficer;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('leadership_term_id')
                    ->label('Leadership term')
                    ->relationship('term', 'name')
                    ->searchable()
                    ->preload()
                    ->live()
                    ->required(),
                Select::make('leadership_category_id')
                    ->label('Category')
                    ->options(fn (Get $get): array => LeadershipCategory::query()
                        ->where('leadership_term_id', $get('leadership_term_id'))
                        ->orderBy('sort_order')
                        ->pluck('name', 'id')
                        ->all())
                    ->live()
                    ->required()
                    ->disabled(fn (Get $get): bool => blank($get('leadership_term_id'))),
                TextInput::make('position')->required()->maxLength(150),
                TextInput::make('region')->maxLength(150),
                Select::make('parent_id')
                    ->label('Reports to')
                    ->options(fn (Get $get): array => LeadershipOfficer::query()
                        ->with('profile')
                        ->where('leadership_term_id', $get('leadership_term_id'))
                        ->get()
                        ->mapWithKeys(fn (LeadershipOfficer $appointment): array => [
                            $appointment->id => $appointment->profile->full_name.' — '.$appointment->position,
                        ])
                        ->all())
                    ->searchable()
                    ->disabled(fn (Get $get): bool => blank($get('leadership_term_id'))),
                TextInput::make('sort_order')->integer()->default(0)->required(),
                Toggle::make('is_visible')->label('Show appointment publicly')->default(true),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('position')
            ->columns([
                TextColumn::make('term.name')->label('Term')->sortable(),
                TextColumn::make('category.name')->label('Category')->sortable(),
                TextColumn::make('position')->searchable()->sortable(),
                TextColumn::make('region')->toggleable(),
                ToggleColumn::make('is_visible')->label('Visible'),
            ])
            ->headerActions([
                CreateAction::make(),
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
            ->defaultSort('sort_order');
    }
}
