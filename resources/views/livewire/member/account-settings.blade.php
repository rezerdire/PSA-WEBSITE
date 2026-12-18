<div x-data="{ dirty: false }" x-on:input="dirty = true" x-on:change="dirty = true" x-on:settings-saved.window="dirty = false" x-on:beforeunload.window="if (dirty) $event.preventDefault()" class="member-settings grid gap-6 sm:gap-8">
    <div class="max-w-3xl">
        <p class="text-xs font-bold uppercase tracking-[.18em] text-[var(--accent)]">Member workspace</p>
        <h1 class="mt-2 text-3xl font-semibold tracking-[-.03em] sm:text-4xl">Account settings</h1>
        <p class="mt-3 max-w-2xl leading-6 text-[var(--muted)]">Manage profile updates and account access in one place. Official PSA records stay protected and clearly marked.</p>
    </div>

    @if ($notice)
        <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-950" role="status"><span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-full bg-emerald-600 text-xs text-white" aria-hidden="true">✓</span><span>{{ $notice }}</span></div>
    @endif
    @error('section')<div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert">{{ $message }}</div>@enderror

    @php
        $settingsSections = [
            'personal' => ['label' => 'Personal Information', 'hint' => 'Identity and legal details'],
            'contact' => ['label' => 'Contact Information', 'hint' => 'How PSA reaches you'],
            'membership' => ['label' => 'Membership Information', 'hint' => 'Official PSA record'],
            'professional' => ['label' => 'Professional Information', 'hint' => 'Credentials and affiliation'],
            'security' => ['label' => 'Account & Security', 'hint' => 'Sign-in protection'],
        ];
    @endphp

    <div class="grid items-start gap-6 lg:grid-cols-[15rem_minmax(0,1fr)] lg:gap-10">
        <nav class="-mx-4 overflow-x-auto border-y border-[var(--line)] bg-[var(--surface)] px-4 py-2 sm:mx-0 sm:rounded-xl sm:border lg:sticky lg:top-28 lg:mx-0 lg:overflow-visible lg:border-0 lg:bg-transparent lg:px-0 lg:py-0" aria-label="Settings sections">
            <div class="flex min-w-max gap-1 lg:grid lg:min-w-0 lg:gap-1">
                @foreach ($settingsSections as $key => $item)
                    <a
                        href="{{ route('member.settings', ['section' => $key]) }}"
                        wire:navigate
                        @click="if (dirty && ! window.confirm('You have unsaved changes. Leave this section?')) $event.preventDefault()"
                        @class([
                            'group flex min-h-12 items-center gap-3 rounded-lg border-l-2 px-3 py-2 text-left transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 lg:w-full',
                            'border-[var(--accent)] bg-[var(--soft)] text-[var(--accent)]' => $section === $key,
                            'border-transparent text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]' => $section !== $key,
                        ])
                        @if ($section === $key) aria-current="page" @endif
                    >
                        <span class="h-2 w-2 shrink-0 rounded-full {{ $section === $key ? 'bg-[var(--accent)]' : 'bg-[var(--line)] group-hover:bg-[var(--accent)]' }}"></span>
                        <span class="min-w-0"><span class="block whitespace-nowrap text-sm font-semibold">{{ $item['label'] }}</span><span class="hidden whitespace-nowrap text-xs text-[var(--muted)] lg:block">{{ $item['hint'] }}</span></span>
                    </a>
                @endforeach
            </div>
        </nav>

        <section class="min-w-0" aria-live="polite">
            @if ($section === 'personal')
                <div class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8">
                    <div class="flex flex-col items-start gap-3 border-b border-[var(--line)] pb-6 sm:flex-row sm:justify-between sm:gap-4"><div><h2 class="text-xl font-semibold">Personal Information</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">Identity fields come from the approved PSA membership record. Your profile photo can be submitted for review here.</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-900">Photo approval</span></div>
                    <dl class="mt-7 grid gap-x-8 gap-y-6 sm:grid-cols-2">
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Legal name</dt><dd class="mt-1 text-base font-semibold">{{ $member->displayName() }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Gender</dt><dd class="mt-1 text-base font-semibold">{{ $member->gender ?: 'Not recorded' }}</dd></div>
                        <div class="sm:col-span-2"><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">PSA ID</dt><dd class="mt-1 font-mono text-base font-semibold tracking-wide">{{ $member->member_id_no }}</dd></div>
                    </dl>
                    @if ($member->approvedPhoto)
                        <figure class="mt-8 flex items-center gap-4 rounded-xl bg-[var(--soft)] p-3"><img src="{{ route('member.photo', ['member' => $member]) }}" alt="{{ $member->displayName() }} profile photo" width="72" height="72" class="h-[72px] w-[72px] rounded-full object-cover object-top"><figcaption><p class="text-sm font-semibold">Current profile photo</p><p class="mt-1 text-xs text-[var(--muted)]">Approved and visible in your member profile.</p></figcaption></figure>
                    @endif
                    <p class="mt-8 rounded-xl bg-[var(--soft)] px-4 py-3 text-sm text-[var(--muted)]">Need to correct an identity field? Contact the PSA Secretariat so the official record can be reviewed safely.</p>
                    <form wire:submit="savePersonalInformation" class="mt-7 grid gap-5 border-t border-[var(--line)] pt-7">
                        <div><h3 class="font-semibold">Profile photo</h3><p class="mt-1 text-sm text-[var(--muted)]">Choose a photo, position the face, and confirm the square crop. A PSA administrator must approve it before it becomes active.</p></div>
                        <div x-data="memberPhotoCropper" x-on:settings-saved.window="resetAfterSave()" class="member-photo-cropper">
                            <div wire:ignore>
                                <div class="flex flex-wrap items-center gap-4">
                                <div x-show="previewUrl" x-cloak class="flex min-w-0 items-center gap-3">
                                    <img :src="previewUrl" alt="New profile photo preview" width="72" height="72" class="h-[72px] w-[72px] shrink-0 rounded-full object-cover">
                                    <div class="min-w-0"><p class="text-sm font-semibold">New photo ready</p><p class="mt-1 text-xs text-[var(--muted)]">This preview matches the square image submitted for approval.</p></div>
                                </div>
                                <button type="button" class="inline-flex min-h-11 items-center rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 py-2.5 text-sm font-semibold text-[var(--ink)] transition-colors hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="replacePhoto()">Change photo</button>
                                <input x-ref="picker" @change="choose($event)" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="sr-only">
                            </div>

                            <div x-cloak x-show="modalOpen" x-transition.opacity class="fixed inset-0 z-[70] flex items-end justify-center bg-[var(--profile-backdrop)] p-0 sm:items-center sm:p-6" role="presentation" @click.self="cancelCrop()">
                                <section x-show="modalOpen" x-transition class="member-photo-cropper flex max-h-[100dvh] w-full flex-col overflow-hidden bg-[var(--surface)] sm:max-h-[min(92dvh,48rem)] sm:max-w-2xl sm:rounded-3xl sm:border sm:border-[var(--line)] sm:shadow-[var(--shadow)]" role="dialog" aria-modal="true" aria-labelledby="photo-crop-title" aria-describedby="photo-crop-help" @keydown.escape.window="cancelCrop()">
                                    <header class="flex items-center justify-between gap-4 border-b border-[var(--line)] px-4 py-3 sm:px-6 sm:py-4">
                                        <div><h2 id="photo-crop-title" class="text-base font-semibold">Adjust profile photo</h2><p id="photo-crop-help" class="mt-0.5 text-xs text-[var(--muted)]">Drag to reposition · pinch or scroll to zoom</p></div>
                                        <button x-ref="closeButton" type="button" class="grid min-h-11 min-w-11 place-items-center rounded-xl text-[var(--muted)] hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" aria-label="Cancel photo crop" @click="cancelCrop()"><span class="text-2xl leading-none" aria-hidden="true">×</span></button>
                                    </header>
                                    <div class="grid min-h-0 gap-4 overflow-y-auto p-4 sm:p-6">
                                        <div class="relative mx-auto aspect-square w-full max-w-[32rem] overflow-hidden rounded-2xl bg-[var(--ink)]" @wheel.prevent="zoomBy($event.deltaY < 0 ? .08 : -.08)">
                                            <img x-ref="cropImage" :src="sourceUrl" alt="Profile photo crop preview" class="block max-w-full" @load="mountCropper()" x-on:error="imageError = true; cropperReady = false">
                                        </div>
                                        <p x-show="imageError" x-cloak class="rounded-xl bg-red-50 px-3 py-2 text-sm text-red-800" role="alert">This image could not be previewed. Choose another JPG, PNG, or WebP file.</p>
                                        <div class="grid gap-4 sm:grid-cols-[1fr_auto] sm:items-center">
                                            <label class="grid gap-2 text-sm font-semibold">Zoom <input type="range" min="1" max="3" step="0.01" :value="zoom" @input="zoomTo($event.target.value)" class="w-full accent-[var(--accent)]"><span class="text-xs font-normal text-[var(--muted)]" x-text="`${Number(zoom).toFixed(2)}×`"></span></label>
                                            <div class="flex items-center gap-2">
                                                <button type="button" class="min-h-11 rounded-xl border border-[var(--line)] px-3 text-sm font-semibold hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="rotateBy(-90)" aria-label="Rotate counterclockwise">↶</button>
                                                <button type="button" class="min-h-11 rounded-xl border border-[var(--line)] px-3 text-sm font-semibold hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="rotateBy(90)" aria-label="Rotate clockwise">↷</button>
                                            </div>
                                        </div>
                                        <label class="grid gap-2 text-sm font-semibold">Straighten <input type="range" min="-45" max="45" step="1" :value="rotation" @input="setRotation($event.target.value)" class="w-full accent-[var(--accent)]"><span class="text-xs font-normal text-[var(--muted)]">Fine-angle adjustment: <span x-text="`${rotation}°`"></span></span></label>
                                    </div>
                                    <footer class="flex flex-col-reverse gap-2 border-t border-[var(--line)] px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6 sm:py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <button type="button" class="min-h-11 rounded-xl px-3 text-sm font-semibold text-[var(--muted)] hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="resetCrop()">Reset</button>
                                            <button type="button" class="min-h-11 rounded-xl px-3 text-sm font-semibold text-[var(--accent)] hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="replacePhoto()">Replace photo</button>
                                        </div>
                                        <div class="grid grid-cols-2 gap-2 sm:flex">
                                            <button type="button" class="min-h-11 rounded-xl border border-[var(--line)] px-4 text-sm font-semibold hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]" @click="cancelCrop()">Cancel</button>
                                            <button type="button" class="min-h-11 rounded-xl bg-[var(--accent)] px-4 py-2 text-sm font-semibold text-white hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] disabled:opacity-60" @click="confirmCrop()" :disabled="processing || !cropperReady || imageError"><span x-show="!processing && cropperReady" x-cloak>Confirm crop</span><span x-show="processing" x-cloak>Preparing…</span><span x-show="!processing && !cropperReady" x-cloak>Loading…</span></button>
                                        </div>
                                    </footer>
                                </section>
                            </div>
                            </div>
                            <input x-ref="livewireFile" wire:model="photo" type="file" class="sr-only">
                            <input x-ref="prepared" wire:model="photoCropPrepared" type="hidden" value="0">
                        </div>
                        @error('photo')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                        <label class="grid gap-2 text-sm font-semibold">Reason <span class="font-normal text-[var(--muted)]">(optional)</span><textarea wire:model="reason" rows="3" class="rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 py-3 font-normal focus:border-[var(--accent)] focus:outline-none"></textarea></label>
                        @error('reason')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center sm:justify-between sm:gap-4"><span class="text-xs text-[var(--muted)]">Photo changes are recorded in your activity history.</span><button type="submit" class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 disabled:opacity-60" wire:loading.attr="disabled" wire:target="savePersonalInformation"><span wire:loading.remove wire:target="savePersonalInformation">Submit photo for review</span><span wire:loading wire:target="savePersonalInformation">Submitting…</span></button></div>
                    </form>
                </div>
            @elseif ($section === 'contact')
                <div class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8">
                    <div class="border-b border-[var(--line)] pb-6"><div class="flex flex-col items-start gap-3 sm:flex-row sm:justify-between sm:gap-4"><div><h2 class="text-xl font-semibold">Contact Information</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">Submit contact and address changes for membership approval. Approved values remain unchanged until review.</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-900">Approval required</span></div></div>
                    <form wire:submit="saveContactInformation" class="mt-7 grid gap-5 sm:grid-cols-2">
                        <label class="grid gap-2 text-sm font-semibold sm:col-span-2">Official membership email<input wire:model="officialEmail" type="email" autocomplete="email" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                        @error('officialEmail')<p class="text-sm text-red-700 sm:col-span-2">{{ $message }}</p>@enderror
                        <label class="grid gap-2 text-sm font-semibold">Phone<input wire:model="phone" type="text" aria-describedby="phone-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('phone')<span id="phone-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold">Mobile<input wire:model="mobile" type="text" aria-describedby="mobile-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('mobile')<span id="mobile-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold sm:col-span-2">Address line 1<input wire:model="addressLine1" type="text" aria-describedby="address-line-1-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('addressLine1')<span id="address-line-1-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold sm:col-span-2">Address line 2<input wire:model="addressLine2" type="text" aria-describedby="address-line-2-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('addressLine2')<span id="address-line-2-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold">City<input wire:model="city" type="text" aria-describedby="city-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('city')<span id="city-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold">Province<input wire:model="province" type="text" aria-describedby="province-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('province')<span id="province-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold">Postal code<input wire:model="postalCode" type="text" aria-describedby="postal-code-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('postalCode')<span id="postal-code-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        <label class="grid gap-2 text-sm font-semibold">Country<input wire:model="country" type="text" aria-describedby="country-error" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none">@error('country')<span id="country-error" class="text-xs font-normal text-red-700">{{ $message }}</span>@enderror</label>
                        @error('section')<p class="text-sm text-red-700 sm:col-span-2">{{ $message }}</p>@enderror
                        <div class="flex items-center justify-between gap-4 pt-2 sm:col-span-2"><span class="text-xs text-[var(--muted)]">Changes are saved as a review request.</span><button type="submit" class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 disabled:opacity-60" wire:loading.attr="disabled" wire:target="saveContactInformation"><span wire:loading.remove wire:target="saveContactInformation">Save contact changes</span><span wire:loading wire:target="saveContactInformation">Saving…</span></button></div>
                    </form>
                </div>
            @elseif ($section === 'membership')
                <div class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8">
                    <div class="flex flex-col items-start gap-3 border-b border-[var(--line)] pb-6 sm:flex-row sm:justify-between sm:gap-4"><div><h2 class="text-xl font-semibold">Membership Information</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">This is the official membership record imported from PSA sources.</p></div><span class="rounded-full bg-[var(--soft)] px-3 py-1 text-xs font-bold text-[var(--accent)]">Read-only</span></div>
                    <dl class="mt-7 grid gap-x-8 gap-y-6 sm:grid-cols-2">
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Membership status</dt><dd class="mt-1 text-base font-semibold">{{ $member->membership_status ?: 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Membership type</dt><dd class="mt-1 text-base font-semibold">{{ $member->membershipType?->name ?: 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Chapter</dt><dd class="mt-1 text-base font-semibold">{{ $member->chapter?->name ?: 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">CME units</dt><dd class="mt-1 text-base font-semibold">{{ $member->cme_units ?? 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Account balance</dt><dd class="mt-1 text-base font-semibold">{{ $member->balance !== null ? number_format((float) $member->balance, 2) : 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Fellow details</dt><dd class="mt-1 text-base font-semibold">{{ $member->fellow_details ?: 'Not recorded' }}</dd></div>
                    </dl>
                </div>
            @elseif ($section === 'professional')
                <div class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8">
                    <div class="border-b border-[var(--line)] pb-6"><div class="flex flex-col items-start gap-3 sm:flex-row sm:justify-between sm:gap-4"><div><h2 class="text-xl font-semibold">Professional Information</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">PRC and specialty details are official records. Hospital affiliation updates require review.</p></div><span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-bold text-amber-900">Mixed access</span></div></div>
                    <dl class="mt-7 grid gap-x-8 gap-y-6 border-b border-[var(--line)] pb-7 sm:grid-cols-2">
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">PRC license</dt><dd class="mt-1 text-base font-semibold">{{ $member->prc_license_no ?: 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Professional title</dt><dd class="mt-1 text-base font-semibold">{{ $member->professional_title ?: 'Not recorded' }}</dd></div>
                        <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Specialty</dt><dd class="mt-1 text-base font-semibold">{{ $member->specialty ?: 'Not recorded' }}</dd></div>
                    </dl>
                    @if ($hasPrimaryHospital)
                        <form wire:submit="saveProfessionalInformation" class="mt-7 grid gap-5">
                            <div><h3 class="font-semibold">Primary hospital affiliation</h3><p class="mt-1 text-sm text-[var(--muted)]">Update the local affiliation record; legacy matching is verified separately before export.</p></div>
                            <label class="grid gap-2 text-sm font-semibold">Hospital name<input wire:model="hospitalName" type="text" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            <div class="grid gap-5 sm:grid-cols-2"><label class="grid gap-2 text-sm font-semibold">Department<input wire:model="hospitalDepartment" type="text" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label><label class="grid gap-2 text-sm font-semibold">Position<input wire:model="hospitalPosition" type="text" class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label></div>
                            <div class="flex flex-col items-stretch gap-3 pt-2 sm:flex-row sm:items-center sm:justify-between sm:gap-4"><span class="text-xs text-[var(--muted)]">Changes are saved as a review request.</span><button type="submit" class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 disabled:opacity-60" wire:loading.attr="disabled" wire:target="saveProfessionalInformation"><span wire:loading.remove wire:target="saveProfessionalInformation">Save affiliation changes</span><span wire:loading wire:target="saveProfessionalInformation">Saving…</span></button></div>
                        </form>
                    @else
                        <div class="mt-7 rounded-xl bg-[var(--soft)] px-4 py-4 text-sm leading-6 text-[var(--muted)]">No local hospital affiliation is currently linked to this member record. Contact the PSA Secretariat to establish the affiliation before requesting an update.</div>
                    @endif
                </div>
            @else
                <div class="grid gap-6">
                    <section class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8" aria-labelledby="login-email-heading">
                        <div class="border-b border-[var(--line)] pb-6"><h2 id="login-email-heading" class="text-xl font-semibold">Login email</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">Changing this address requires verification before portal access resumes.</p></div>
                        <form wire:submit="updateEmail" class="mt-7 grid max-w-xl gap-4">
                            <label class="grid gap-2 text-sm font-semibold">Email address<input wire:model="email" type="email" autocomplete="email" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            @error('email')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                            <label class="grid gap-2 text-sm font-semibold">Current password<input wire:model="emailCurrentPassword" type="password" autocomplete="current-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            @error('emailCurrentPassword')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                            <div><button type="submit" class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 text-sm font-semibold text-white transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 disabled:opacity-60" wire:loading.attr="disabled" wire:target="updateEmail"><span wire:loading.remove wire:target="updateEmail">Update login email</span><span wire:loading wire:target="updateEmail">Updating…</span></button></div>
                        </form>
                    </section>
                    <section class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8" aria-labelledby="password-heading">
                        <div class="border-b border-[var(--line)] pb-6"><h2 id="password-heading" class="text-xl font-semibold">Password</h2><p class="mt-2 max-w-2xl text-sm leading-6 text-[var(--muted)]">Use a unique password with at least 12 characters. Passwords are never recorded in activity history.</p></div>
                        <form wire:submit="updatePassword" class="mt-7 grid max-w-xl gap-4">
                            <label class="grid gap-2 text-sm font-semibold">Current password<input wire:model="currentPassword" type="password" autocomplete="current-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            @error('currentPassword')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                            <label class="grid gap-2 text-sm font-semibold">New password<input wire:model="newPassword" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            <label class="grid gap-2 text-sm font-semibold">Confirm new password<input wire:model="newPassword_confirmation" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal focus:border-[var(--accent)] focus:outline-none"></label>
                            @error('newPassword')<p class="text-sm text-red-700">{{ $message }}</p>@enderror
                            <div><button type="submit" class="min-h-12 rounded-xl border border-[var(--accent)] px-5 py-3 text-sm font-semibold text-[var(--accent)] transition-colors hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 disabled:opacity-60" wire:loading.attr="disabled" wire:target="updatePassword"><span wire:loading.remove wire:target="updatePassword">Change password</span><span wire:loading wire:target="updatePassword">Updating…</span></button></div>
                        </form>
                    </section>
                </div>
            @endif
        </section>
    </div>
</div>
