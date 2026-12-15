<?php

namespace App\Filament\Resources\Events;

use App\Filament\Resources\Events\Pages\ManageEvents;
use App\Models\Event;
use App\Services\EventEditor;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventResource extends Resource
{
    protected static ?string $model = Event::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Events & programs';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->required()->maxLength(255),
            TextInput::make('category')->required()->maxLength(255),
            Textarea::make('description')->maxLength(5000)->columnSpanFull(),
            DatePicker::make('event_date')->label('Event date'),
            DatePicker::make('deadline'),
            TextInput::make('location')->maxLength(255),
            Select::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'])->default('draft')->required(),
            TextInput::make('cta_label')->label('Link label')->maxLength(80)->required(fn (Get $get): bool => filled($get('cta_url'))),
            TextInput::make('cta_url')->label('Link URL')->maxLength(2048)->rules(['url:http,https'])->required(fn (Get $get): bool => filled($get('cta_label'))),
            FileUpload::make('poster_upload')->label('Event poster')->storeFiles(false)->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)->live(),
            TextInput::make('poster_alt')->label('Poster alternative text')->maxLength(255)->required(fn (Get $get, ?Event $record): bool => filled($get('poster_upload')) || filled($record?->poster_path)),
            FileUpload::make('video_upload')->label('Highlight video (optional)')->storeFiles(false)->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])->maxSize(102400)->live(),
            FileUpload::make('video_poster_upload')->label('Video thumbnail (optional)')->helperText('A thumbnail keeps the original orientation visible. If omitted, enter the source dimensions below.')->storeFiles(false)->image()->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])->maxSize(10240)->live(),
            TextInput::make('video_alt')->label('Video alternative text')->maxLength(255)->required(fn (Get $get, ?Event $record): bool => filled($get('video_upload')) || filled($record?->video_path)),
            TextInput::make('video_width')->label('Video width')->numeric()->minValue(1)->maxValue(10000)->helperText('Source width in pixels.'),
            TextInput::make('video_height')->label('Video height')->numeric()->minValue(1)->maxValue(10000)->helperText('Source height in pixels.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('title')->searchable()->sortable(),
            TextColumn::make('category')->searchable(),
            TextColumn::make('event_date')->label('Event date')->date()->sortable(),
            TextColumn::make('status')->badge(),
            TextColumn::make('video_path')->label('Highlight')->formatStateUsing(fn (?string $state): string => $state ? 'Ready' : 'None')->badge(),
            TextColumn::make('is_featured')->label('Featured')->formatStateUsing(fn ($state): string => $state ? 'Yes' : 'No'),
            TextColumn::make('sort_order')->label('Order')->sortable(),
        ])->headerActions([
            CreateAction::make()->using(fn (array $data): Event => app(EventEditor::class)->save(new Event, $data)),
        ])->recordActions([
            EditAction::make()->using(fn (Event $record, array $data): Event => app(EventEditor::class)->save($record, $data)),
            DeleteAction::make()->using(fn (Event $record): bool => app(EventEditor::class)->delete($record)),
        ])->defaultSort('sort_order')->paginated([20, 50, 100]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageEvents::route('/')];
    }
}
