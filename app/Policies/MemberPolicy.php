<?php

namespace App\Policies;

use App\Models\Member;
use App\Models\User;

class MemberPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyPermission(['membership.view', 'membership.edit', 'membership.manage']);
    }

    public function view(User $user, Member $member): bool
    {
        return $user->hasAnyPermission(['membership.view', 'membership.edit', 'membership.manage'])
            || ($user->member_id === $member->id);
    }

    public function viewActivity(User $user, Member $member): bool
    {
        return $user->hasPermission('membership.audit.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('membership.manage');
    }

    public function update(User $user, Member $member): bool
    {
        return $user->hasAnyPermission(['membership.edit', 'membership.manage']);
    }

    public function delete(User $user, Member $member): bool
    {
        return $user->hasPermission('membership.manage');
    }
}
