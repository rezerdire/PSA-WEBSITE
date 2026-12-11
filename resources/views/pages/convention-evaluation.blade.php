<x-layouts.app :title="'Convention Evaluation | '.$convention['organizer']">
    <div class="mx-auto w-[min(1440px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <div class="grid overflow-hidden rounded-md border border-[var(--line)] bg-[var(--surface)] lg:grid-cols-[35fr_65fr]">
            <x-sections.convention.identity :convention="$convention" />
            <section class="min-w-0 px-6 py-9 sm:px-12 sm:py-14 lg:px-10 xl:px-16" aria-labelledby="evaluation-title">
                <a href="{{ route('convention.show') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[var(--accent)] underline underline-offset-4"><svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M20 12H5m6-6-6 6 6 6"/></svg>Back to convention portal</a>
                <h1 id="evaluation-title" class="mt-5 text-[clamp(2.15rem,4vw,4rem)] leading-[1.05] font-semibold tracking-[-.04em]">Convention Evaluation</h1>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-[var(--muted)]">Enter the PSA ID used for the {{ $convention['year'] }} convention to check your registration and evaluation status.</p>
                <div class="mt-8 max-w-xl rounded-md border border-[var(--line)] bg-[var(--soft)] p-6 sm:p-8">
                    <h2 class="text-2xl font-semibold">Check your PSA ID</h2>
                    <form method="POST" action="{{ route('convention.evaluation.check') }}" class="mt-5">
                        @csrf
                        <label for="psa_id" class="block text-sm font-semibold">PSA ID</label>
                        <input id="psa_id" name="psa_id" type="text" value="{{ old('psa_id', $psaId ?? '') }}" maxlength="100" required autocomplete="off" aria-describedby="psa-hint @error('psa_id') psa-error @enderror" @error('psa_id') aria-invalid="true" @enderror class="mt-2 min-h-12 w-full rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-base text-[var(--ink)]">
                        <p id="psa-hint" class="mt-2 text-sm text-[var(--muted)]">Numeric IDs use at least four digits; for example, 1 becomes 0001.</p>
                        @error('psa_id')<p id="psa-error" class="mt-2 text-sm font-semibold text-red-700 dark:text-red-300">{{ $message }}</p>@enderror
                        <button type="submit" class="mt-5 inline-flex min-h-12 items-center rounded-sm border border-white/30 bg-[#152d4d] px-5 font-semibold text-white transition-colors hover:bg-[#28537a]">Verify PSA ID</button>
                    </form>
                </div>
                @if (isset($status))
                    <div role="status" class="mt-6 max-w-xl rounded-md border border-[var(--line)] bg-[var(--surface)] p-6">
                        @if ($attendee && filled($attendee->first_name) && filled($attendee->last_name))
                            <p class="text-sm font-semibold text-[var(--muted)]">Name</p>
                            <p class="mt-1 text-lg font-semibold">{{ implode(' ', array_filter([$attendee->first_name, $attendee->middle_name, $attendee->last_name])) }}</p>
                        @endif
                        @if ($status === 'not-registered')
                            <p>We could not find this PSA ID. Check your ID or contact the convention organizers.</p>
                        @elseif ($status === 'incomplete')
                            <p>We need to complete your registration details before continuing. Please contact the convention organizers.</p>
                        @elseif ($status === 'not-configured')
                            <p class="mt-4">Your PSA ID is verified, but evaluation services are not configured. Please contact the convention organizers.</p>
                        @elseif ($status === 'unavailable')
                            <p class="mt-4">We could not verify the response sheet right now. Please try again later.</p>
                        @elseif ($status === 'eligible')
                            <p class="mt-4">Your PSA ID is verified and no evaluation response was found.</p>
                            <a href="{{ $convention['evaluation_form_url'] }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-12 items-center rounded-sm border border-white/30 bg-[#152d4d] px-5 font-semibold text-white hover:bg-[#28537a]">Open Evaluation Form <span class="sr-only">(opens a new tab)</span></a>
                            <p class="mt-4 text-sm text-[var(--muted)]">After submitting the evaluation, return here and verify your PSA ID again.</p>
                        @elseif ($status === 'completed')
                            <p class="mt-4">Your evaluation has been completed. Your certificate is available below.</p>
                            <div class="mt-5 flex flex-wrap gap-3">
                                <form method="POST" action="{{ route('convention.evaluation.certificate') }}" target="_blank">@csrf<input type="hidden" name="psa_id" value="{{ $psaId }}"><input type="hidden" name="preview" value="1"><button class="min-h-12 rounded-sm border border-[var(--accent)] px-5 font-semibold text-[var(--accent)] hover:bg-[var(--soft)]">Preview certificate <span class="sr-only">(opens a new tab)</span></button></form>
                                <form method="POST" action="{{ route('convention.evaluation.certificate') }}">@csrf<input type="hidden" name="psa_id" value="{{ $psaId }}"><button class="min-h-12 rounded-sm border border-white/30 bg-[#152d4d] px-5 font-semibold text-white hover:bg-[#28537a]">Download certificate</button></form>
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-layouts.app>
