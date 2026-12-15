<?php

namespace App\Filament\Resources\GalleryAlbums\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class GalleryAlbumForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')->required()->alphaDash()->unique(ignoreRecord: true)->maxLength(255),
                Textarea::make('description')->maxLength(5000)->columnSpanFull(),
                DatePicker::make('event_date'),
                TextInput::make('year')->integer()->minValue(1900)->maxValue(2100),
                Select::make('status')
                    ->options(['draft' => 'Draft', 'published' => 'Published'])
                    ->default('draft')
                    ->required(),
                DateTimePicker::make('published_at')->seconds(false),
                Select::make('cover_photo_id')
                    ->label('Cover photo')
                    ->relationship('coverPhoto', 'original_filename')
                    ->searchable()
                    ->preload(),
                TextInput::make('sort_order')->integer()->default(0)->required(),
            ])
            ->columns(2);
    }
}
