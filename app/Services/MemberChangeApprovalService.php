<?php

namespace App\Services;

use App\Exceptions\StaleMemberChangeRequest;
use App\Models\Member;
use App\Models\MemberChangeRequest;
use App\Models\MemberChangeRequestItem;
use App\Models\MemberHospital;
use App\Models\MemberPhoto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MemberChangeApprovalService
{
    public function __construct(private readonly ActivityLogService $activityLogs) {}

    private const MEMBER_FIELDS = [
        'official_email', 'phone', 'mobile', 'address_line_1', 'address_line_2',
        'city', 'province', 'postal_code', 'country',
    ];

    private const HOSPITAL_FIELDS = ['hospital_name', 'department', 'position'];

    public function approveItem(MemberChangeRequestItem $item, User $reviewer): void
    {
        try {
            DB::transaction(function () use ($item, $reviewer): void {
                $item = MemberChangeRequestItem::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();
                $request = MemberChangeRequest::query()->with('member')->whereKey($item->member_change_request_id)->lockForUpdate()->firstOrFail();
                $member = $request->member()->lockForUpdate()->firstOrFail();

                $this->assertReviewable($request, $item, $reviewer);
                if ($member->profile_version !== $request->original_profile_version) {
                    throw new StaleMemberChangeRequest('The member profile changed after this request was submitted.');
                }

                if ($item->entity_type === 'member') {
                    $this->approveMemberField($member, $item);
                } elseif ($item->entity_type === 'member_hospital') {
                    $this->approveHospitalField($item);
                } elseif ($item->entity_type === 'member_photo') {
                    $this->approvePhoto($item);
                } else {
                    throw new InvalidArgumentException('This entity type cannot be approved.');
                }

                $item->update(['decision' => 'approved']);
                $this->finalize($request, $reviewer, $member);
            });
        } catch (StaleMemberChangeRequest $exception) {
            MemberChangeRequest::query()->whereKey($item->member_change_request_id)->update([
                'status' => 'conflict',
                'reviewed_by' => $reviewer->id,
                'reviewed_at' => now(),
                'reviewer_reason' => $exception->getMessage(),
            ]);
            $conflictedRequest = MemberChangeRequest::query()->with('member')->find($item->member_change_request_id);
            if ($conflictedRequest) {
                $this->activityLogs->record(
                    $reviewer,
                    'member.change_conflict',
                    'A member change request became stale during review.',
                    $conflictedRequest,
                    $conflictedRequest->member,
                    outcome: 'conflict',
                    metadata: ['request_id' => $conflictedRequest->id, 'item_id' => $item->id],
                );
            }

            throw $exception;
        }
    }

    public function rejectItem(MemberChangeRequestItem $item, User $reviewer, string $reason): void
    {
        DB::transaction(function () use ($item, $reviewer, $reason): void {
            $item = MemberChangeRequestItem::query()->whereKey($item->id)->lockForUpdate()->firstOrFail();
            $request = MemberChangeRequest::query()->whereKey($item->member_change_request_id)->with('member')->lockForUpdate()->firstOrFail();
            $this->assertReviewable($request, $item, $reviewer);
            $item->update(['decision' => 'rejected', 'rejection_reason' => $reason]);
            $this->finalize($request, $reviewer, $request->member);
        });
    }

    private function assertReviewable(MemberChangeRequest $request, MemberChangeRequestItem $item, User $reviewer): void
    {
        abort_unless($reviewer->hasPermission('membership.review'), 403);
        if ($request->status !== 'pending' || $item->decision !== 'pending') {
            throw new InvalidArgumentException('This change is no longer pending review.');
        }
    }

    private function approveMemberField(object $member, MemberChangeRequestItem $item): void
    {
        if (! in_array($item->field_name, self::MEMBER_FIELDS, true)) {
            throw new InvalidArgumentException('This member field cannot be changed through approval.');
        }
        $member->setAttribute($item->field_name, $item->new_value);
        $member->save();
    }

    private function approveHospitalField(MemberChangeRequestItem $item): void
    {
        if (! in_array($item->field_name, self::HOSPITAL_FIELDS, true) || ! $item->entity_id) {
            throw new InvalidArgumentException('Hospital changes require an existing local affiliation record.');
        }
        $hospital = MemberHospital::query()->findOrFail($item->entity_id);
        $hospital->update([$item->field_name => $item->new_value]);
    }

    private function approvePhoto(MemberChangeRequestItem $item): void
    {
        if ($item->field_name !== 'path' || ! $item->entity_id) {
            throw new InvalidArgumentException('Photo changes require a local photo record.');
        }
        $photo = MemberPhoto::query()->findOrFail($item->entity_id);
        MemberPhoto::query()->where('member_id', $photo->member_id)->whereKeyNot($photo->id)->update(['approved_at' => null]);
        $photo->update(['approved_at' => now()]);
    }

    private function finalize(MemberChangeRequest $request, User $reviewer, ?Member $member = null): void
    {
        $request->load('items');
        if ($request->items->contains(fn (MemberChangeRequestItem $change): bool => $change->decision === 'pending')) {
            return;
        }
        $status = $request->items->contains(fn (MemberChangeRequestItem $change): bool => $change->decision === 'approved') ? 'approved' : 'rejected';
        if ($status === 'approved') {
            $member?->increment('profile_version');
        }
        $request->update(['status' => $status, 'reviewed_by' => $reviewer->id, 'reviewed_at' => now()]);
        $approvedItems = $request->items->where('decision', 'approved');
        $this->activityLogs->record(
            $reviewer,
            'member.change_'.$status,
            'Member change request '.$status.' by administrator.',
            $request,
            $member,
            $approvedItems->mapWithKeys(fn (MemberChangeRequestItem $change): array => [$change->field_name => $change->old_value])->all(),
            $approvedItems->mapWithKeys(fn (MemberChangeRequestItem $change): array => [$change->field_name => $change->new_value])->all(),
            $status === 'approved' ? 'success' : 'rejected',
            ['request_id' => $request->id, 'item_count' => $request->items->count()],
        );
    }
}
