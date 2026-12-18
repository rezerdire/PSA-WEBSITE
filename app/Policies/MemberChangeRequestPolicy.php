<?php

namespace App\Policies;

use App\Models\MemberChangeRequest;
use App\Models\User;

class MemberChangeRequestPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('membership.review');
    }

    public function view(User $user, MemberChangeRequest $request): bool
    {
        return $user->hasPermission('membership.review');
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, MemberChangeRequest $request): bool
    {
        return $user->hasPermission('membership.review');
    }

    public function delete(User $user, MemberChangeRequest $request): bool
    {
        return false;
    }
}
