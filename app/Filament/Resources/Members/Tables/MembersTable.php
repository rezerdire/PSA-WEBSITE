<?php

namespace App\Filament\Resources\Members\Tables;

use App\Filament\Resources\Members\MemberResource;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('approved_photo')
                    ->label('Photo')
                    ->getStateUsing(fn (Member $record): ?string => $record->approvedPhoto ? route('member.photo', ['member' => $record]) : null)
                    ->circular()
                    ->size(40),
                TextColumn::make('member_id_no')->label('PSA ID')->searchable()->sortable(),
                TextColumn::make('first_name')->searchable(),
                TextColumn::make('last_name')->searchable()->sortable(),
                TextColumn::make('chapter.name')->label('Chapter')->searchable(),
                TextColumn::make('membership_status')->badge(),
                TextColumn::make('membershipType.name')->label('Type'),
                TextColumn::make('source_synced_at')->label('Last source sync')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('membership_status')->options(['active' => 'Active', 'inactive' => 'Inactive', 'suspended' => 'Suspended']),
            ])
            ->recordActions([
                Action::make('view_activity')
                    ->label('View Activity')
                    ->icon('heroicon-o-clock')
                    ->visible(fn (): bool => auth()->user()?->hasPermission('membership.audit.view') ?? false)
                    ->url(fn (Member $record): string => MemberResource::getUrl('activity', ['record' => $record])),
                EditAction::make(),
            ])
            ->toolbarActions([BulkActionGroup::make([])])
            ->defaultSort('last_name')
            ->paginated([25, 50, 100]);
    }
}
