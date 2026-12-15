<?php

namespace App\Filament\Resources\Announcements\Tables;

use App\Models\Announcement;
use App\Services\AnnouncementEditor;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class AnnouncementsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('photo_path')
                    ->label('Poster')
                    ->getStateUsing(fn (Announcement $record): ?string => $record->photo_path ? route('announcements.photo', ['announcement' => $record, 'variant' => 'display']) : null)
                    ->square(),
                TextColumn::make('title')->searchable()->sortable()->wrap(),
                TextColumn::make('category')->badge()->searchable(),
                TextColumn::make('priority')->badge()->color(fn (string $state): string => match ($state) {
                    'urgent' => 'danger',
                    'high' => 'warning',
                    default => 'gray',
                }),
                TextColumn::make('status')->badge(),
                TextColumn::make('published_at')->dateTime()->sortable(),
                TextColumn::make('expires_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived']),
                SelectFilter::make('priority')->options(['normal' => 'Normal', 'high' => 'High', 'urgent' => 'Urgent']),
                SelectFilter::make('category')->options(fn (): array => Announcement::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category', 'category')->all()),
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                Action::make('preview')
                    ->label('Preview')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Announcement $record): string => route('announcements.show', $record))
                    ->openUrlInNewTab(),
                Action::make('publish')
                    ->label('Publish')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (Announcement $record): bool => $record->status !== 'published')
                    ->action(fn (Announcement $record): Announcement => app(AnnouncementEditor::class)->publish($record)),
                EditAction::make(),
                DeleteAction::make()->using(fn (Announcement $record): bool => app(AnnouncementEditor::class)->delete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('published_at', 'desc');
    }
}
