<?php

namespace App\Filament\Resources\Announcements\Schemas;

use App\Models\Announcement;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class AnnouncementForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('slug')->maxLength(255)->helperText('Leave blank to generate from the title.'),
                TextInput::make('category')->required()->maxLength(80)->default('Society update'),
                Select::make('priority')->options(['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent'])->default('normal')->required(),
                Toggle::make('is_featured')->label('Featured announcement')->default(false),
                Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])->default('draft')->required(),
                Textarea::make('summary')->label('Short summary')->helperText('Leave blank to generate it from the announcement body.')->maxLength(500)->columnSpanFull(),
                RichEditor::make('body')->required()->maxLength(10000)->columnSpanFull(),
                FileUpload::make('photo_upload')->label('Announcement poster (optional)')->storeFiles(false)->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)->live(),
                TextInput::make('photo_alt')->label('Photo alternative text')->maxLength(255)->required(fn (Get $get, ?Announcement $record): bool => filled($get('photo_upload')) || filled($record?->photo_path)),
                DateTimePicker::make('published_at')->seconds(false),
                DateTimePicker::make('expires_at')->seconds(false)->after('published_at'),
                TextInput::make('sort_order')->integer()->minValue(-100000)->maxValue(100000)->default(0)->required(),
                TextInput::make('cta_label')->label('Action label (optional)')->maxLength(80)->required(fn (Get $get): bool => filled($get('cta_url'))),
                TextInput::make('cta_url')->label('Action URL (optional)')->maxLength(2048)->rules(['url:http,https'])->required(fn (Get $get): bool => filled($get('cta_label'))),
            ])->columns(2);
    }
}
