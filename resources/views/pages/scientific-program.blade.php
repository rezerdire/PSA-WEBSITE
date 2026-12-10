<x-layouts.app :title="'Scientific Program '.$convention['year'].' | '.$convention['organizer']">
    <div class="mx-auto w-[min(1440px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <div class="grid overflow-hidden rounded-md border border-[var(--line)] bg-[var(--surface)] lg:grid-cols-[35fr_65fr]">
            <x-sections.convention.identity :convention="$convention" />

            <section class="min-w-0 px-6 py-9 sm:px-12 sm:py-14 lg:px-10 xl:px-16" aria-labelledby="program-title">
                <a href="{{ route('convention.show') }}" class="group inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[var(--accent)] underline underline-offset-4">
                    <svg class="h-5 w-5 transition-transform motion-safe:group-hover:-translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M20 12H5m6-6-6 6 6 6"/></svg>
                    Back to convention portal
                </a>
                <h1 id="program-title" class="mt-5 text-[clamp(2.15rem,4vw,4rem)] leading-[1.05] font-semibold tracking-[-.04em] text-balance">Scientific Program</h1>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-[var(--muted)]">Select an image to view it at full size and zoom in.</p>

                <div class="mt-8 grid gap-6 sm:mt-10">
                    @foreach ($convention['program_images'] as $image)
                        <figure class="overflow-hidden rounded-md border border-[var(--line)] bg-[var(--surface)]">
                            <figcaption class="flex flex-wrap items-center justify-between gap-2 bg-[var(--soft)] px-5 py-3 sm:px-6">
                                <span class="text-lg font-semibold">{{ $image['label'] }}</span>
                                <a href="{{ asset($image['path']) }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-semibold text-[var(--accent)] underline underline-offset-4">View full-size image <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 19 19 5M8 5h11v11"/></svg><span class="sr-only">: {{ $image['label'] }}</span></a>
                            </figcaption>
                            <a href="{{ asset($image['path']) }}" aria-label="View full-size image: {{ $image['label'] }}" class="block focus-visible:outline-offset-[-4px]">
                                <img src="{{ asset($image['path']) }}" alt="{{ $image['alt'] }}" width="{{ $image['width'] }}" height="{{ $image['height'] }}" @if (! $loop->first) loading="lazy" @endif decoding="async" class="block h-auto w-full">
                            </a>
                        </figure>
                    @endforeach
                </div>
            </section>
        </div>
    </div>
</x-layouts.app>
