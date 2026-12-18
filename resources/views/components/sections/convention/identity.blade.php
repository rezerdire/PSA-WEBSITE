@props(['convention', 'heading' => false, 'posterOnly' => false])

<section {{ $attributes->class(['relative isolate flex min-w-0 flex-col overflow-hidden bg-[#152d4d] px-6 py-8 text-white sm:px-12 sm:py-12', 'convention-poster-only' => $posterOnly, 'lg:px-10 xl:px-14' => ! $posterOnly]) }} aria-label="Convention information">
    <img src="{{ asset($convention['background_image']) }}" alt="" aria-hidden="true" width="{{ data_get($convention, 'poster.width', 2400) }}" height="{{ data_get($convention, 'poster.height', 1200) }}" fetchpriority="high" class="pointer-events-none absolute inset-0 -z-20 h-full w-full {{ $posterOnly ? 'object-fill' : 'object-cover object-[75%_center] sm:object-[85%_center] lg:object-right' }}">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 -z-10 {{ $posterOnly ? 'bg-transparent' : 'bg-[#101d3a]/75' }}"></div>
    @unless ($posterOnly)
        <p class="max-w-64 text-xs leading-relaxed font-semibold uppercase tracking-[.16em] text-[#f4d18a]">{{ $convention['organizer'] }}</p>
        <div class="mt-9 sm:mt-16 lg:mt-20">
            <p class="text-[clamp(5rem,13vw,9rem)] leading-[.8] font-semibold tracking-[-.04em]">{{ $convention['year'] }}</p>
            @if ($heading)
                <h1 class="mt-6 max-w-sm text-3xl leading-[1.08] font-semibold tracking-[-.04em] text-balance sm:mt-7 sm:text-4xl"><span class="text-[#f4d18a]">{{ $convention['edition'] }}</span> {{ $convention['title'] }}</h1>
            @else
                <p class="mt-6 max-w-sm text-3xl leading-[1.08] font-semibold tracking-[-.04em] text-balance sm:mt-7 sm:text-4xl"><span class="text-[#f4d18a]">{{ $convention['edition'] }}</span> {{ $convention['title'] }}</p>
            @endif
            <p class="mt-4 max-w-sm text-base leading-relaxed font-semibold text-[#c5f1df] sm:mt-6 sm:text-lg">{{ $convention['theme'] }}</p>
        </div>
        <div class="mt-7 grid gap-4 border-t border-white/35 pt-6 text-base text-white sm:mt-10 sm:grid-cols-2 sm:gap-5 sm:pt-7 lg:mt-12 lg:grid-cols-1">
            <div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-[#f4d18a]" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg><span>{{ $convention['dates'] }}</span></div>
            <div class="flex gap-3"><svg class="mt-0.5 h-5 w-5 shrink-0 text-[#f4d18a]" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg><span>{{ $convention['venue'] }}<br>{{ $convention['location'] }}</span></div>
        </div>
    @endunless
</section>
