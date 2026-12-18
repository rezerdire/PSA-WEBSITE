<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Models\ActivityLog;
use App\Models\Member;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Resources\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;

class ViewMemberActivity extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string $resource = MemberResource::class;

    protected string $view = 'filament.resources.members.pages.view-member-activity';

    public Member $member;

    public ?string $lastLoginAt = null;

    public ?string $lastActivityAt = null;

    public function mount(int|string $record): void
    {
        $this->member = Member::query()->findOrFail($record);
        Gate::authorize('viewActivity', $this->member);
        $this->lastLoginAt = $this->member->activityLogs()->where('action', 'auth.login.succeeded')->latest()->value('created_at');
        $this->lastActivityAt = $this->member->activityLogs()->latest()->value('created_at');
    }

    public function getTitle(): string
    {
        return 'Activity · '.$this->member->displayName();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('back')->label('Back to members')->url(MemberResource::getUrl('index'))->color('gray'),
        ];
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(ActivityLog::query()->where('member_id', $this->member->id)->with('actor')->latest('created_at')->latest('id'))
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime()->sortable(),
                TextColumn::make('action')->label('Activity')->badge()->searchable(),
                TextColumn::make('description')->wrap()->searchable(),
                TextColumn::make('actor.name')->label('Actor')->default('System'),
                TextColumn::make('actor_type')->label('Actor type')->badge()->formatStateUsing(fn (?string $state): string => match ($state) {
                    'administrator' => 'Administrator',
                    'member' => 'Member',
                    default => 'System',
                }),
                TextColumn::make('outcome')->badge()->color(fn (string $state): string => match ($state) {
                    'success' => 'success',
                    'failed', 'conflict', 'rejected' => 'danger',
                    default => 'gray',
                }),
                TextColumn::make('old_values')->label('Before')->formatStateUsing(fn (?array $state): string => $this->formatValues($state))->wrap()->toggleable(),
                TextColumn::make('new_values')->label('After')->formatStateUsing(fn (?array $state): string => $this->formatValues($state))->wrap()->toggleable(),
            ])
            ->filters([
                SelectFilter::make('action')->label('Activity type')->options(fn (): array => ActivityLog::query()->where('member_id', $this->member->id)->distinct()->orderBy('action')->pluck('action', 'action')->all()),
                SelectFilter::make('outcome')->options(['success' => 'Success', 'failed' => 'Failed', 'rejected' => 'Rejected', 'conflict' => 'Conflict']),
                Filter::make('date_range')->schema([
                    DatePicker::make('from')->label('From'),
                    DatePicker::make('until')->label('Until'),
                ])->query(function (Builder $query, array $data): Builder {
                    return $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '>=', Carbon::parse($date)))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->whereDate('created_at', '<=', Carbon::parse($date)));
                }),
            ])
            ->recordActions([
                Action::make('details')
                    ->label('Details')
                    ->modalHeading(fn (ActivityLog $record): string => $record->description ?: $record->action)
                    ->modalContent(fn (ActivityLog $record) => view('filament.resources.members.pages.activity-details', ['activity' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close'),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([25, 50, 100]);
    }

    private function formatValues(?array $values): string
    {
        return collect($values ?? [])->map(fn (mixed $value, string $key): string => $key.': '.(is_scalar($value) || $value === null ? (string) ($value ?? '—') : '[redacted]'))->implode(' · ');
    }
}
