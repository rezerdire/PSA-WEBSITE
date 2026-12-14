<?php

namespace App\Filament\Resources\OfficerProfiles;

use App\Filament\Resources\OfficerProfiles\Pages\CreateOfficerProfile;
use App\Filament\Resources\OfficerProfiles\Pages\EditOfficerProfile;
use App\Filament\Resources\OfficerProfiles\Pages\ListOfficerProfiles;
use App\Filament\Resources\OfficerProfiles\RelationManagers\AppointmentsRelationManager;
use App\Filament\Resources\OfficerProfiles\Schemas\OfficerProfileForm;
use App\Filament\Resources\OfficerProfiles\Tables\OfficerProfilesTable;
use App\Models\OfficerProfile;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class OfficerProfileResource extends Resource
{
    protected static ?string $model = OfficerProfile::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'Officer profiles';

    protected static string|\UnitEnum|null $navigationGroup = 'Organizational Structure';

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function form(Schema $schema): Schema
    {
        return OfficerProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OfficerProfilesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            AppointmentsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOfficerProfiles::route('/'),
            'create' => CreateOfficerProfile::route('/create'),
            'edit' => EditOfficerProfile::route('/{record}/edit'),
        ];
    }
}
