<?php

namespace App\Filament\Resources\MemberAccounts\Pages;

use App\Filament\Resources\MemberAccounts\MemberAccountResource;
use App\Services\ActivityLogService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditMemberAccount extends EditRecord
{
    protected static string $resource = MemberAccountResource::class;

    /** @var array<string, mixed> */
    private array $auditBefore = [];

    public function getSubheading(): ?string
    {
        return 'Account changes are recorded under your administrator account and visible in the member activity history.';
    }

    protected function beforeSave(): void
    {
        $this->auditBefore = Arr::only(
            $this->record->getRawOriginal(),
            config('activity.auditable_fields', []),
        );
    }

    protected function afterSave(): void
    {
        $fields = config('activity.auditable_fields', []);
        $changedFields = array_values(array_intersect(array_keys($this->record->getChanges()), $fields));

        if ($changedFields === []) {
            return;
        }

        $member = $this->record->member;
        app(ActivityLogService::class)->record(
            auth()->user(),
            'admin.member_account.updated',
            'Administrator updated the member account.',
            $this->record,
            $member,
            Arr::only($this->auditBefore, $changedFields),
            Arr::only($this->record->getRawOriginal(), $changedFields),
            metadata: [
                'member_id_no' => $member?->member_id_no,
                'item_count' => count($changedFields),
            ],
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
