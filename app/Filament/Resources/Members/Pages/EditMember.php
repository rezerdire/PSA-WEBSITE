<?php

namespace App\Filament\Resources\Members\Pages;

use App\Filament\Resources\Members\MemberResource;
use App\Services\ActivityLogService;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditMember extends EditRecord
{
    protected static string $resource = MemberResource::class;

    /** @var array<string, mixed> */
    private array $auditBefore = [];

    public function getSubheading(): ?string
    {
        return 'Changes are recorded under your administrator account and visible in the member activity history.';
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

        $oldValues = Arr::only($this->auditBefore, $changedFields);
        $newValues = Arr::only($this->record->getRawOriginal(), $changedFields);

        app(ActivityLogService::class)->record(
            auth()->user(),
            'admin.member.updated',
            'Administrator updated the member record.',
            $this->record,
            $this->record,
            $oldValues,
            $newValues,
            metadata: [
                'member_id_no' => $this->record->member_id_no,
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
