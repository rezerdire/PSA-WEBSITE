<?php

namespace App\Filament\Resources\SyncBatches\Pages;

use App\Filament\Resources\SyncBatches\SyncBatchResource;
use App\Services\LegacyMemberPhotoService;
use App\Services\MembershipSyncCsvService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Storage;

class ListSyncBatches extends ListRecords
{
    protected static string $resource = SyncBatchResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('importCsv')
                ->label('Import CSV')
                ->schema([FileUpload::make('csv')->required()->storeFiles(false)->acceptedFileTypes(['text/csv', 'text/plain'])->maxSize(10240)])
                ->requiresConfirmation()
                ->action(function (array $data): void {
                    $preview = app(MembershipSyncCsvService::class)->previewImport($data['csv']->getRealPath());
                    if ($preview['errors'] !== []) {
                        Notification::make()->title('Import rejected')->body(implode(' ', $preview['errors']))->danger()->send();

                        return;
                    }
                    app(MembershipSyncCsvService::class)->applyImport($preview['rows'], auth()->user(), 'Filament CSV import');
                    Notification::make()->title('Import applied')->body(count($preview['rows']).' row(s) processed.')->success()->send();
                }),
            Action::make('exportApproved')
                ->label('Export approved changes')
                ->requiresConfirmation()
                ->action(function () {
                    $path = app(MembershipSyncCsvService::class)->exportApprovedChanges(auth()->user());

                    return response()->download(Storage::disk('local')->path($path), 'membership-changes.csv');
                }),
            Action::make('exportLegacyPhotos')
                ->label('Export mem_pics.csv')
                ->requiresConfirmation()
                ->action(function () {
                    $path = 'membership-sync/exports/mem_pics-'.now()->format('Ymd-His').'.csv';
                    app(LegacyMemberPhotoService::class)->exportCsv(Storage::disk('local')->path($path));

                    return response()->download(Storage::disk('local')->path($path), 'mem_pics.csv');
                }),
        ];
    }
}
