<x-layouts.app :title="$convention['title'].' '.$convention['year'].' | '.$convention['organizer']">
    <div class="mx-auto w-[min(1440px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <div class="grid overflow-hidden rounded-md border border-[var(--line)] bg-[var(--surface)] lg:grid-cols-[35fr_65fr]">
            <x-sections.convention.identity :convention="$convention" :heading="true" />

            <section class="min-w-0 px-6 py-9 sm:px-12 sm:py-14 lg:px-10 xl:px-16" aria-labelledby="portal-title">
                <p class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--muted)]">Convention Portal / {{ $convention['year'] }}</p>
                <h2 id="portal-title" class="mt-4 max-w-xl text-[clamp(2.15rem,4vw,4rem)] leading-[1.05] font-semibold tracking-[-.04em] text-balance">Your convention,<br> all in one place.</h2>

                <div class="relative mt-8 overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] p-6 sm:mt-10 sm:p-8">
                    <div class="relative z-10 max-w-md">
                        <p class="text-xs font-semibold uppercase tracking-[.16em] text-[var(--muted)]">Delegate Services</p>
                        <h3 class="mt-3 text-3xl font-semibold tracking-[-.03em]">Evaluation Form</h3>
                        <p class="mt-2 max-w-sm text-base leading-relaxed text-[var(--muted)]">Verify your convention registration and open the evaluation form.</p>
                        <a href="{{ route('convention.evaluation') }}" class="group mt-6 inline-flex min-h-12 items-center gap-5 rounded-sm border border-white/20 bg-[#152d4d] px-5 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#28537a]">Access Evaluation <svg class="h-5 w-5 transition-transform motion-safe:group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a>
                    </div>
                    <svg class="absolute right-7 top-1/2 hidden h-32 w-32 -translate-y-1/2 text-[var(--accent)] opacity-35 xl:block" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 120 120"><rect x="24" y="21" width="72" height="88" rx="3"/><rect x="43" y="14" width="34" height="14" rx="3"/><path d="m38 49 5 5 9-10m8 6h20M38 72l5 5 9-10m8 6h20M38 94l5 5 9-10m8 6h20"/></svg>
                </div>

                <div class="mt-10">
                    <h3 class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Explore convention resources</h3>
                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ($convention['resources'] as $resource)
                            <x-sections.convention.resource :resource="$resource" />
                        @endforeach
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
