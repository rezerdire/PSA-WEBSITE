<?php

namespace App\Filament\Resources\ChapterPresidents\Pages;

use App\Filament\Resources\ChapterPresidents\ChapterPresidentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListChapterPresidents extends ListRecords
{
    protected static string $resource = ChapterPresidentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
