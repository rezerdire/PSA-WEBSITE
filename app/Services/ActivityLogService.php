<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class ActivityLogService
{
    /**
     * @param  array<string, mixed>  $oldValues
     * @param  array<string, mixed>  $newValues
     * @param  array<string, mixed>  $metadata
     */
    public function record(
        ?User $actor,
        string $action,
        string $description,
        ?Model $subject = null,
        ?Member $member = null,
        array $oldValues = [],
        array $newValues = [],
        string $outcome = 'success',
        array $metadata = [],
    ): ActivityLog {
        $memberId = $member?->id ?? $actor?->member_id ?? $this->subjectMemberId($subject);
        $actorType = $actor?->member_id ? 'member' : ($actor ? 'administrator' : ($member ? 'member' : 'system'));

        return ActivityLog::query()->create([
            'actor_id' => $actor?->id,
            'member_id' => $memberId,
            'actor_type' => $actorType,
            'action' => $action,
            'description' => $description,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'metadata' => Arr::only($metadata, config('activity.metadata_keys', [])),
            'old_values' => $this->redactValues($oldValues),
            'new_values' => $this->redactValues($newValues),
            'outcome' => $outcome,
            'ip_address' => app()->runningInConsole() ? null : request()->ip(),
            'user_agent' => app()->runningInConsole() ? null : request()->userAgent(),
        ]);
    }

    /** @param array<string, mixed> $values */
    private function redactValues(array $values): array
    {
        $allowed = config('activity.auditable_fields', []);

        return collect($values)
            ->filter(fn (mixed $value, string|int $key): bool => is_string($key) && in_array($key, $allowed, true))
            ->map(fn (mixed $value): mixed => is_scalar($value) || $value === null ? $value : '[redacted]')
            ->all();
    }

    private function subjectMemberId(?Model $subject): ?int
    {
        if (! $subject) {
            return null;
        }
        if ($subject instanceof Member) {
            return $subject->getKey();
        }

        $memberId = $subject->getAttribute('member_id');

        return $memberId ? (int) $memberId : null;
    }
}
