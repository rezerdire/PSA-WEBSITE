<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\MemberVerificationCodeNotification;
use Illuminate\Support\Facades\Hash;

class MemberVerificationCodeService
{
    public function issue(User $user): void
    {
        $code = (string) random_int(100000, 999999);
        $user->forceFill([
            'verification_code_hash' => Hash::make($code),
            'verification_code_expires_at' => now()->addMinutes(10),
            'verification_code_attempts' => 0,
        ])->save();
        $user->notify(new MemberVerificationCodeNotification($code));
    }
}
