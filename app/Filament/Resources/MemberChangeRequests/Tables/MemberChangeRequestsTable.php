<?php

namespace App\Filament\Resources\MemberChangeRequests\Tables;

use App\Models\MemberChangeRequest;
use App\Services\MemberChangeApprovalService;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class MemberChangeRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('member.member_id_no')->label('PSA ID')->searchable()->sortable(),
                TextColumn::make('member.last_name')->label('Member')->formatStateUsing(fn (?string $state, MemberChangeRequest $record): string => $record->member?->displayName() ?: (string) $state),
                TextColumn::make('status')->badge(),
                TextColumn::make('items_count')->counts('items')->label('Fields'),
                TextColumn::make('created_at')->dateTime()->sortable(),
                TextColumn::make('reviewed_at')->dateTime(),
            ])
            ->filters([SelectFilter::make('status')->options(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'conflict' => 'Conflict'])])
            ->recordActions([
                Action::make('approve_all')
                    ->label('Approve pending')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (MemberChangeRequest $record): bool => $record->status === 'pending')
                    ->action(function (MemberChangeRequest $record): void {
                        $service = app(MemberChangeApprovalService::class);
                        foreach ($record->items()->where('decision', 'pending')->get() as $item) {
                            $service->approveItem($item, auth()->user());
                        }
                    }),
                Action::make('reject_all')
                    ->label('Reject pending')
                    ->color('danger')
                    ->schema([Textarea::make('reason')->required()->maxLength(1000)])
                    ->visible(fn (MemberChangeRequest $record): bool => $record->status === 'pending')
                    ->action(function (MemberChangeRequest $record, array $data): void {
                        $service = app(MemberChangeApprovalService::class);
                        foreach ($record->items()->where('decision', 'pending')->get() as $item) {
                            $service->rejectItem($item, auth()->user(), $data['reason']);
                        }
                    }),
                EditAction::make(),
            ])
            ->paginated([25, 50, 100]);
    }
}
