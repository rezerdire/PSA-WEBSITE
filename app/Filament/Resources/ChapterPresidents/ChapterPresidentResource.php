<?php

namespace App\Filament\Resources\ChapterPresidents;

use App\Filament\Resources\ChapterPresidents\Pages\CreateChapterPresident;
use App\Filament\Resources\ChapterPresidents\Pages\EditChapterPresident;
use App\Filament\Resources\ChapterPresidents\Pages\ListChapterPresidents;
use App\Filament\Resources\ChapterPresidents\Schemas\ChapterPresidentForm;
use App\Filament\Resources\ChapterPresidents\Tables\ChapterPresidentsTable;
use App\Models\ChapterPresident;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ChapterPresidentResource extends Resource
{
    protected static ?string $model = ChapterPresident::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static ?string $navigationLabel = 'Chapter Presidents';

    protected static UnitEnum|string|null $navigationGroup = 'Leadership';

    public static function form(Schema $schema): Schema
    {
        return ChapterPresidentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ChapterPresidentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListChapterPresidents::route('/'),
            'create' => CreateChapterPresident::route('/create'),
            'edit' => EditChapterPresident::route('/{record}/edit'),
        ];
    }
}
