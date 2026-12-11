<?php

namespace App\Policies;

use App\Models\ConventionAttendee;
use App\Models\User;

class ConventionAttendeePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, ConventionAttendee $attendee): bool
    {
        return true;
    }

    public function downloadCertificate(User $user, ConventionAttendee $attendee): bool
    {
        return true;
    }

    public function delete(User $user, ConventionAttendee $attendee): bool
    {
        return true;
    }
}
