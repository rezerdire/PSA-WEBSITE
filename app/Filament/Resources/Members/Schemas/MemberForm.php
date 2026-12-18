<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('member_id_no')->label('PSA ID')->required()->maxLength(64),
            TextInput::make('first_name')->required(),
            TextInput::make('middle_name'),
            TextInput::make('last_name')->required(),
            TextInput::make('suffix'),
            TextInput::make('prc_license_no')->label('PRC license number'),
            DatePicker::make('prc_license_expires_at')->label('PRC expiry'),
            TextInput::make('official_email')->email(),
            TextInput::make('phone'),
            TextInput::make('mobile'),
            TextInput::make('professional_title'),
            TextInput::make('specialty'),
            Select::make('chapter_id')->relationship('chapter', 'name')->searchable()->preload(),
            Select::make('membership_type_id')->relationship('membershipType', 'name')->searchable()->preload(),
            TextInput::make('membership_status'),
            Textarea::make('fellow_details')->columnSpanFull(),
            TextInput::make('cme_units')->numeric()->readOnly(),
            TextInput::make('balance')->numeric()->readOnly(),
            TextInput::make('address_line_1')->columnSpanFull(),
            TextInput::make('address_line_2')->columnSpanFull(),
            TextInput::make('city'),
            TextInput::make('province'),
            TextInput::make('postal_code'),
            TextInput::make('country'),
        ])->columns(2);
    }
}
