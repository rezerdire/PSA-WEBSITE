<?php

namespace App\Filament\Resources\GalleryAlbums\Pages;

use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Services\GalleryImportService;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListGalleryAlbums extends ListRecords
{
    protected static string $resource = GalleryAlbumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('import')
                ->label('Import folder')
                ->form([
                    TextInput::make('path')
                        ->label('Folder inside gallery-import')
                        ->default(config('gallery.import_path', 'gallery-import'))
                        ->required(),
                    Toggle::make('dry_run')->label('Preview only'),
                ])
                ->action(function (array $data): void {
                    $result = app(GalleryImportService::class)->import($data['path'], (bool) ($data['dry_run'] ?? false));

                    Notification::make()
                        ->success()
                        ->title($result['dry_run'] ? 'Import preview complete' : 'Gallery import queued')
                        ->body("{$result['photos_imported']} imported, {$result['photos_skipped']} skipped.")
                        ->send();
                }),
            CreateAction::make(),
        ];
    }
}
