@props(['exploreCover' => null])

<section class="home-section bg-[var(--section-cool)]" aria-labelledby="explore-title">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-5" data-home-reveal>
            <h2 id="explore-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Explore PSA.</h2>
            <p class="max-w-md text-lg leading-relaxed text-[var(--muted)]">Discover education, gatherings, and connections across our professional community.</p>
        </div>
        <div class="grid gap-4 md:grid-cols-12" data-home-grid>
            <a class="group relative flex min-h-[360px] overflow-hidden rounded-md bg-[#102e4a] text-white md:col-span-7 md:row-span-2" href="{{ route('convention.show') }}">
                @if ($exploreCover)
                    <img class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 motion-safe:group-hover:scale-105" src="{{ $exploreCover->url('display') }}" width="{{ $exploreCover->width ?: 1920 }}" height="{{ $exploreCover->height ?: 1277 }}" loading="lazy" decoding="async" alt="{{ $exploreCover->alt_text ?: $exploreCover->title ?: $exploreCover->original_filename }}">
                @else
                    <img class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 motion-safe:group-hover:scale-105" src="{{ asset('images/backgrounds/annual-convention-2025.webp') }}" width="1920" height="1277" loading="lazy" decoding="async" alt="PSA annual convention">
                @endif
                <span class="absolute inset-0 bg-gradient-to-t from-[#071d31] via-[#071d31]/40 to-transparent"></span>
                <span class="relative mt-auto w-full p-7 sm:p-9"><span class="block text-3xl font-semibold">Conventions</span><span class="mt-2 block text-base text-[#edf6ff]">Explore the annual convention <span aria-hidden="true">↗</span></span></span>
            </a>
            <a class="group flex min-h-44 flex-col justify-between rounded-md border border-[var(--card-line)] bg-[var(--card-warm)] p-7 transition-colors hover:bg-[var(--surface)] md:col-span-5" href="https://www.ovid.com/jnls/pja"><span class="flex items-start justify-between gap-4"><span class="text-2xl font-semibold">Education</span><svg class="h-7 w-7 shrink-0 text-[var(--accent)]" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6c-2-2-5-2.5-8-2v14c3-.5 6 0 8 2m0-14c2-2 5-2.5 8-2v14c-3-.5 6 0 8 2m0-14v14"/></svg></span><span class="text-base text-[var(--muted)]">Read the journal <span aria-hidden="true">↗</span></span></a>
        </div>
    </div>
</section>
