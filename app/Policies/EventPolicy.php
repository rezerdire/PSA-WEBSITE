<?php

namespace App\Policies;

use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function create(User $user): bool
    {
        return (bool) $user->is_admin;
    }

    public function update(User $user, Event $event): bool
    {
        return (bool) $user->is_admin;
    }

    public function delete(User $user, Event $event): bool
    {
        return (bool) $user->is_admin;
    }
}
