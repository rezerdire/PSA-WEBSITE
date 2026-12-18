<?php

namespace App\Livewire\Member;

use App\Models\Member;
use App\Services\ActivityLogService;
use App\Services\MemberPhotoStorage;
use App\Services\MemberVerificationCodeService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithFileUploads;

class AccountSettings extends Component
{
    use WithFileUploads;

    private const SECTIONS = ['personal', 'contact', 'membership', 'professional', 'security'];

    #[Url(as: 'section', except: 'personal')]
    public string $section = 'personal';

    public string $officialEmail = '';

    public string $phone = '';

    public string $mobile = '';

    public string $addressLine1 = '';

    public string $addressLine2 = '';

    public string $city = '';

    public string $province = '';

    public string $postalCode = '';

    public string $country = '';

    public string $hospitalName = '';

    public string $hospitalDepartment = '';

    public string $hospitalPosition = '';

    public bool $hasPrimaryHospital = false;

    public $photo = null;

    public float $photoCropX = 50;

    public float $photoCropY = 25;

    public float $photoZoom = 1;

    public bool $photoCropPrepared = false;

    public string $reason = '';

    public string $email = '';

    public string $emailCurrentPassword = '';

    public string $currentPassword = '';

    public string $newPassword = '';

    public string $newPassword_confirmation = '';

    public string $notice = '';

    public function mount(): void
    {
        $this->section = in_array($this->section, self::SECTIONS, true) ? $this->section : 'personal';
        $member = $this->member();
        $primaryHospital = $member->hospitals()->where('is_primary', true)->first();
        $this->hasPrimaryHospital = (bool) $primaryHospital;

        $this->officialEmail = (string) $member->official_email;
        $this->phone = (string) $member->phone;
        $this->mobile = (string) $member->mobile;
        $this->addressLine1 = (string) $member->address_line_1;
        $this->addressLine2 = (string) $member->address_line_2;
        $this->city = (string) $member->city;
        $this->province = (string) $member->province;
        $this->postalCode = (string) $member->postal_code;
        $this->country = (string) $member->country;
        $this->hospitalName = (string) $primaryHospital?->hospital_name;
        $this->hospitalDepartment = (string) $primaryHospital?->department;
        $this->hospitalPosition = (string) $primaryHospital?->position;
        $this->email = (string) auth()->user()->email;
    }

    public function updatedSection(string $section): void
    {
        if (! in_array($section, self::SECTIONS, true)) {
            $this->section = 'personal';
        }
    }

    public function savePersonalInformation(ActivityLogService $activityLogs): void
    {
        $this->validate([
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photoCropX' => ['numeric', 'min:0', 'max:100'],
            'photoCropY' => ['numeric', 'min:0', 'max:100'],
            'photoZoom' => ['numeric', 'min:1', 'max:3'],
            'photoCropPrepared' => ['boolean'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $this->submitProfileChange($this->member(), [], [], $activityLogs, $this->photo, $this->photoCropPrepared ? [] : [
            'x' => $this->photoCropX,
            'y' => $this->photoCropY,
            'zoom' => $this->photoZoom,
        ]);
    }

    public function saveContactInformation(ActivityLogService $activityLogs): void
    {
        $this->validate([
            'officialEmail' => ['nullable', 'email:rfc', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'mobile' => ['nullable', 'string', 'max:50'],
            'addressLine1' => ['nullable', 'string', 'max:255'],
            'addressLine2' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'province' => ['nullable', 'string', 'max:100'],
            'postalCode' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:100'],
        ]);

        $member = $this->member();
        $this->submitProfileChange($member, [
            'official_email' => $this->officialEmail,
            'phone' => $this->phone,
            'mobile' => $this->mobile,
            'address_line_1' => $this->addressLine1,
            'address_line_2' => $this->addressLine2,
            'city' => $this->city,
            'province' => $this->province,
            'postal_code' => $this->postalCode,
            'country' => $this->country,
        ], [], $activityLogs);
    }

    public function saveProfessionalInformation(ActivityLogService $activityLogs): void
    {
        abort_unless($this->hasPrimaryHospital, 422, 'A local hospital affiliation record is required before it can be updated.');

        $this->validate([
            'hospitalName' => ['nullable', 'string', 'max:255'],
            'hospitalDepartment' => ['nullable', 'string', 'max:255'],
            'hospitalPosition' => ['nullable', 'string', 'max:255'],
        ]);

        $this->submitProfileChange($this->member(), [], [
            'hospital_name' => $this->hospitalName,
            'department' => $this->hospitalDepartment,
            'position' => $this->hospitalPosition,
        ], $activityLogs);
    }

    public function updateEmail(ActivityLogService $activityLogs, MemberVerificationCodeService $verificationCodes): void
    {
        $this->validate([
            'email' => ['required', 'email:rfc', 'max:255', 'unique:users,email,'.auth()->id()],
            'emailCurrentPassword' => ['required', 'string'],
        ]);

        $user = auth()->user();
        abort_unless($user->member_id, 403);
        if (! Hash::check($this->emailCurrentPassword, $user->password)) {
            $this->addError('emailCurrentPassword', 'The current password is incorrect.');

            return;
        }
        if (mb_strtolower(trim($this->email)) === mb_strtolower((string) $user->email)) {
            $this->notice = 'Your email address is already up to date.';

            return;
        }

        $oldEmail = $user->email;
        $user->forceFill([
            'email' => mb_strtolower(trim($this->email)),
            'email_verified_at' => null,
            'account_status' => 'pending_activation',
        ])->save();
        $verificationCodes->issue($user);
        $activityLogs->record($user, 'account.email.changed', 'Member login email was changed and requires verification.', $user, $user->member, ['email' => $oldEmail], ['email' => $user->email]);
        $this->emailCurrentPassword = '';
        $this->notice = 'Email updated. Enter the verification code sent to your new address.';
        $this->dispatch('settings-saved');
    }

    public function updatePassword(ActivityLogService $activityLogs): void
    {
        $this->validate([
            'currentPassword' => ['required', 'string'],
            'newPassword' => ['required', 'confirmed', Password::defaults()],
        ]);

        $user = auth()->user();
        abort_unless($user->member_id, 403);
        if (! Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', 'The current password is incorrect.');

            return;
        }

        $user->forceFill(['password' => $this->newPassword])->save();
        $activityLogs->record($user, 'account.password.changed', 'Member password was changed.', $user, $user->member);
        $this->reset(['currentPassword', 'newPassword', 'newPassword_confirmation']);
        $this->notice = 'Your password was updated.';
        $this->dispatch('settings-saved');
    }

    public function render(): View
    {
        return view('livewire.member.account-settings', ['member' => $this->member()])
            ->layout('components.layouts.member', ['title' => 'Account settings', 'active' => 'settings']);
    }

    private function member(): Member
    {
        $member = auth()->user()->member;
        abort_unless($member, 403);

        return $member;
    }

    /**
     * @param  array<string, mixed>  $memberChanges
     * @param  array<string, mixed>  $hospitalChanges
     */
    private function submitProfileChange(Member $member, array $memberChanges, array $hospitalChanges, ActivityLogService $activityLogs, ?UploadedFile $photo = null, array $photoCrop = []): void
    {
        if ($member->changeRequests()->where('status', 'pending')->exists()) {
            $this->addError('section', 'Resolve your existing pending request before submitting another one.');

            return;
        }

        $hospital = $member->hospitals()->where('is_primary', true)->first();
        $photoData = $photo ? app(MemberPhotoStorage::class)->store($member, $photo, $photoCrop) : null;
        $items = [];
        foreach ($memberChanges as $field => $value) {
            if ((string) $member->{$field} !== (string) $value) {
                $items[] = ['entity_type' => 'member', 'entity_id' => $member->id, 'field_name' => $field, 'old_value' => $member->{$field}, 'new_value' => $value];
            }
        }
        foreach ($hospitalChanges as $field => $value) {
            if ((string) ($hospital?->{$field}) !== (string) $value) {
                $items[] = ['entity_type' => 'member_hospital', 'entity_id' => $hospital?->id, 'field_name' => $field, 'old_value' => $hospital?->{$field}, 'new_value' => $value];
            }
        }

        if ($photoData) {
            $items[] = ['entity_type' => 'member_photo', 'entity_id' => null, 'field_name' => 'path', 'old_value' => null, 'new_value' => $photoData['path']];
        }

        if ($items === []) {
            $this->notice = 'No changes were found.';

            return;
        }

        $user = auth()->user();
        $reason = $this->reason ?: null;
        DB::transaction(function () use ($activityLogs, $items, $member, $photoData, $reason, $user): void {
            $changeRequest = $member->changeRequests()->create([
                'submitted_by' => $user->id,
                'status' => 'pending',
                'reason' => $reason,
                'original_profile_version' => $member->profile_version,
            ]);
            foreach ($items as $item) {
                if ($item['entity_type'] === 'member_photo') {
                    $photoRecord = $member->photos()->create($photoData + ['version' => $member->photos()->max('version') + 1, 'uploaded_by' => $user->id]);
                    $item['entity_id'] = $photoRecord->id;
                }
                $changeRequest->items()->create($item);
            }
            $activityLogs->record(
                $user,
                $photoData ? 'member.photo_change_requested' : 'member.profile_change_requested',
                $photoData ? 'Profile and photo changes submitted for approval.' : 'Profile changes submitted for approval.',
                $changeRequest,
                $member,
                collect($items)->where('entity_type', 'member')->pluck('old_value', 'field_name')->all(),
                collect($items)->where('entity_type', 'member')->pluck('new_value', 'field_name')->all(),
                metadata: ['item_count' => count($items), 'request_id' => $changeRequest->id],
            );

        });

        $this->reset(['photo', 'photoCropX', 'photoCropY', 'photoZoom', 'photoCropPrepared', 'reason']);
        $this->notice = 'Your changes are pending membership review.';
        $this->dispatch('settings-saved');
    }
}
