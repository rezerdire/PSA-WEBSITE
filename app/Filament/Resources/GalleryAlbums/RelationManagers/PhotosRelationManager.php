<?php

namespace App\Filament\Resources\GalleryAlbums\RelationManagers;

use App\Services\GalleryPhotoUploadService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PhotosRelationManager extends RelationManager
{
    protected static string $relationship = 'photos';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')->maxLength(255),
                TextInput::make('alt_text')->maxLength(255),
                Select::make('gallery_day_id')->relationship('day', 'name')->searchable()->preload(),
                Select::make('gallery_category_id')->relationship('category', 'name')->searchable()->preload(),
                TextInput::make('sort_order')->integer()->required(),
            ])
            ->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('original_filename')
            ->columns([
                ImageColumn::make('thumbnail_path')
                    ->disk(config('gallery.disk', 'public'))
                    ->square(),
                TextColumn::make('original_filename')->searchable()->limit(36),
                TextColumn::make('day.name')->label('Day'),
                TextColumn::make('category.name')->label('Category'),
                TextColumn::make('variants_status')->badge(),
            ])
            ->headerActions([
                Action::make('upload')
                    ->label('Upload photos')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->form([
                        FileUpload::make('uploads')
                            ->multiple()
                            ->image()
                            ->storeFiles(false)
                            ->maxSize(51200)
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        $uploaded = 0;

                        foreach ($data['uploads'] ?? [] as $file) {
                            app(GalleryPhotoUploadService::class)->store($this->getOwnerRecord(), $file);
                            $uploaded++;
                        }

                        Notification::make()
                            ->success()
                            ->title("{$uploaded} photo(s) uploaded")
                            ->send();
                    }),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
