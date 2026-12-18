<?php

namespace App\Filament\Resources\MemberChangeRequests;

use App\Filament\Resources\MemberChangeRequests\Pages\EditMemberChangeRequest;
use App\Filament\Resources\MemberChangeRequests\Pages\ListMemberChangeRequests;
use App\Filament\Resources\MemberChangeRequests\Schemas\MemberChangeRequestForm;
use App\Filament\Resources\MemberChangeRequests\Tables\MemberChangeRequestsTable;
use App\Models\MemberChangeRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class MemberChangeRequestResource extends Resource
{
    protected static ?string $model = MemberChangeRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected static UnitEnum|string|null $navigationGroup = 'Membership';

    protected static ?string $navigationLabel = 'Change requests';

    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()?->can('viewAny', MemberChangeRequest::class) ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return MemberChangeRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberChangeRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberChangeRequests::route('/'),
            'edit' => EditMemberChangeRequest::route('/{record}/edit'),
        ];
    }
}
