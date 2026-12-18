<?php

namespace App\Policies;

use App\Models\SyncBatch;
use App\Models\User;

class SyncBatchPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasPermission('sync.view');
    }

    public function view(User $user, SyncBatch $syncBatch): bool
    {
        return $user->hasPermission('sync.view');
    }

    public function create(User $user): bool
    {
        return $user->hasPermission('sync.manage');
    }

    public function update(User $user, SyncBatch $syncBatch): bool
    {
        return $user->hasPermission('sync.manage');
    }

    public function delete(User $user, SyncBatch $syncBatch): bool
    {
        return false;
    }
}
