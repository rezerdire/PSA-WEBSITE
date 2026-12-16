<?php

namespace App\Filament\Resources\LeadershipTerms\RelationManagers;

use App\Filament\Resources\ChapterPresidents\Schemas\ChapterPresidentForm;
use App\Filament\Resources\ChapterPresidents\Tables\ChapterPresidentsTable;
use App\Models\LeadershipTerm;
use App\Services\LeadershipStructure;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class ChapterPresidentsRelationManager extends RelationManager
{
    protected static string $relationship = 'chapterPresidents';

    protected static ?string $title = 'Chapter Presidents roster';

    public function form(Schema $schema): Schema
    {
        return ChapterPresidentForm::configure($schema);
    }

    public function table(Table $table): Table
    {
        return ChapterPresidentsTable::configure($table)
            ->headerActions([
                Action::make('importRoster')
                    ->label('Import existing roster')
                    ->form([
                        Select::make('source_term_id')
                            ->label('Source term')
                            ->options(fn (): array => LeadershipTerm::query()
                                ->orderByDesc('starts_at')
                                ->pluck('name', 'id')
                                ->all())
                            ->required(),
                    ])
                    ->requiresConfirmation()
                    ->action(function (array $data, LeadershipTerm $ownerRecord): void {
                        $source = LeadershipTerm::query()->findOrFail($data['source_term_id']);
                        $count = app(LeadershipStructure::class)->importChapterPresidents($source, $ownerRecord);

                        Notification::make()
                            ->success()
                            ->title('Chapter roster imported')
                            ->body("{$count} chapter president records copied for editing.")
                            ->send();
                    }),
                CreateAction::make(),
            ]);
    }
}
