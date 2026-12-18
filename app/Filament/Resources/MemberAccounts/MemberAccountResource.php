<?php

namespace App\Filament\Resources\MemberAccounts;

use App\Filament\Resources\MemberAccounts\Pages\EditMemberAccount;
use App\Filament\Resources\MemberAccounts\Pages\ListMemberAccounts;
use App\Filament\Resources\MemberAccounts\Schemas\MemberAccountForm;
use App\Filament\Resources\MemberAccounts\Tables\MemberAccountsTable;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use UnitEnum;

class MemberAccountResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserCircle;

    protected static UnitEnum|string|null $navigationGroup = 'Membership';

    protected static ?string $navigationLabel = 'Member accounts';

    public static function canViewAny(): bool
    {
        return auth()->user()?->hasAnyPermission(['membership.view', 'membership.account.edit', 'membership.manage']) ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasAnyPermission(['membership.account.edit', 'membership.manage']) ?? false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNotNull('member_id')->with('member');
    }

    public static function form(Schema $schema): Schema
    {
        return MemberAccountForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MemberAccountsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return ['index' => ListMemberAccounts::route('/'), 'edit' => EditMemberAccount::route('/{record}/edit')];
    }
}
