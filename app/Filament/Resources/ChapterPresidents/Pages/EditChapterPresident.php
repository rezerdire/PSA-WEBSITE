<?php

namespace App\Filament\Resources\ChapterPresidents\Pages;

use App\Filament\Resources\ChapterPresidents\ChapterPresidentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditChapterPresident extends EditRecord
{
    protected static string $resource = ChapterPresidentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
