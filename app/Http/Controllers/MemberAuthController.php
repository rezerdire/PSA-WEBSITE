<?php

namespace App\Http\Controllers;

use App\Http\Requests\MemberActivateRequest;
use App\Http\Requests\VerifyMemberCodeRequest;
use App\Models\Member;
use App\Models\User;
use App\Services\ActivityLogService;
use App\Services\MemberVerificationCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MemberAuthController extends Controller
{
    public function __construct(
        private readonly ActivityLogService $activityLogs,
        private readonly MemberVerificationCodeService $verificationCodes,
    ) {}

    public function showLogin(): View
    {
        return view('member.login');
    }

    public function showActivation(): View
    {
        return view('member.activate');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()->where('email', $credentials['email'])->first();
        $valid = $user
            && $user->member_id
            && $user->account_status === 'active'
            && $user->hasVerifiedEmail()
            && Hash::check($credentials['password'], $user->password);

        if (! $valid) {
            if ($user?->member_id) {
                $this->activityLogs->record(null, 'auth.login.failed', 'Member sign-in failed.', member: $user->member, outcome: 'failed');
            }

            return back()->withErrors(['email' => 'These credentials are not valid for the member portal.'])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $this->activityLogs->record($user, 'auth.login.succeeded', 'Member signed in successfully.', $user, $user->member);
        $request->session()->regenerate();

        return redirect()->intended(route('member.dashboard'));
    }

    public function showForgotPassword(): View
    {
        return view('member.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate(['email' => ['required', 'email:rfc']]);
        $user = User::query()->where('email', $validated['email'])->whereNotNull('member_id')->first();

        if ($user) {
            Password::sendResetLink(['email' => $user->email]);
            $this->activityLogs->record($user, 'account.recovery.requested', 'Password recovery was requested.', $user, $user->member);
        }

        return back()->with('status', 'If that email belongs to a member account, a reset link has been sent.');
    }

    public function showResetPassword(string $token): View
    {
        return view('member.reset-password', ['token' => $token, 'email' => request('email')]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email:rfc'],
            'password' => ['required', 'confirmed', 'min:12'],
        ]);
        $status = Password::reset($credentials, function (User $user, string $password): void {
            $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
        });

        if ($status === Password::PASSWORD_RESET) {
            $user = User::query()->where('email', $credentials['email'])->whereNotNull('member_id')->first();
            if ($user) {
                $this->activityLogs->record($user, 'account.password.changed', 'Member password was reset.', $user, $user->member);
            }

            return redirect()->route('member.login')->with('status', 'Your password has been reset.');
        }

        $user = User::query()->where('email', $credentials['email'])->whereNotNull('member_id')->first();
        if ($user) {
            $this->activityLogs->record($user, 'account.recovery.failed', 'Password recovery could not be completed.', $user, $user->member, outcome: 'failed');
        }

        return back()->withErrors(['email' => __($status)])->withInput();
    }

    public function activate(MemberActivateRequest $request): RedirectResponse
    {
        $email = Str::lower($request->string('email')->toString());
        $member = Member::query()->whereRaw('LOWER(official_email) = ?', [$email])->first();
        $user = $member?->user;

        if (! $member || ($user && ($user->hasVerifiedEmail() || $user->account_status !== 'pending_activation'))) {
            return back()->withErrors(['email' => 'We could not verify this email against an eligible member record.'])->withInput();
        }

        $user ??= new User;
        $user->fill([
            'name' => $member->displayName(),
            'email' => $email,
            'password' => $request->string('password')->toString(),
            'member_id' => $member->id,
            'account_status' => 'pending_activation',
            'email_verified_at' => null,
        ]);
        $user->save();
        $this->activityLogs->record($user, 'account.activation.started', 'Member account activation started.', $user, $member);
        $this->verificationCodes->issue($user);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('verification.notice');
    }

    public function sendVerificationCode(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user?->member_id || $user->hasVerifiedEmail()) {
            return back()->withErrors(['code' => 'This account does not require verification.']);
        }

        $this->verificationCodes->issue($user);
        $this->activityLogs->record($user, 'account.verification_code.sent', 'A member verification code was sent.', $user, $user->member);

        return back()->with('status', 'A verification code has been sent to your email address.');
    }

    public function verifyCode(VerifyMemberCodeRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->verification_code_hash || ! $user->verification_code_expires_at || $user->verification_code_expires_at->isPast()) {
            $this->activityLogs->record($user, 'account.verification_code.failed', 'Member verification code was expired.', $user, $user->member, outcome: 'failed');

            return back()->withErrors(['code' => 'This verification code has expired. Request a new code.']);
        }

        if ($user->verification_code_attempts >= 5) {
            $this->activityLogs->record($user, 'account.verification_code.failed', 'Member verification code attempts were exhausted.', $user, $user->member, outcome: 'failed');

            return back()->withErrors(['code' => 'Too many invalid code attempts. Request a new code.']);
        }

        $user->increment('verification_code_attempts');
        if (! Hash::check($request->string('code')->toString(), $user->verification_code_hash)) {
            $this->activityLogs->record($user, 'account.verification_code.failed', 'Member verification code was invalid.', $user, $user->member, outcome: 'failed');

            return back()->withErrors(['code' => 'That verification code is invalid.']);
        }

        $user->forceFill([
            'email_verified_at' => now(),
            'account_status' => 'active',
            'verification_code_hash' => null,
            'verification_code_expires_at' => null,
            'verification_code_attempts' => 0,
        ])->save();
        $this->activityLogs->record($user, 'account.email_verified', 'Member email address was verified.', $user, $user->member);

        return redirect()->route('member.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            $this->activityLogs->record($user, 'auth.logout', 'Member signed out.', $user, $user->member);
        }
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('member.login');
    }
}
