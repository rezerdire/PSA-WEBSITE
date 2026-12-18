@php
    $conventionSlides = $conventionPosters->map(fn (array $poster) => [
        'eyebrow' => $poster['label'],
        'title' => $poster['title'],
        'description' => $poster['description'],
        'href' => $poster['href'],
        'image' => asset($poster['path']),
        'mobile_image' => ! empty($poster['mobile_path']) ? asset($poster['mobile_path']) : null,
        'alt' => $poster['alt'],
        'width' => $poster['width'],
        'height' => $poster['height'],
    ]);
@endphp

<section class="explore-section home-section bg-[var(--section-cool)]" aria-labelledby="explore-title" x-data="{ active: 0, total: {{ count($conventionSlides) }}, autoplay: null, next() { this.active = (this.active + 1) % this.total }, previous() { this.active = (this.active - 1 + this.total) % this.total }, go(index) { this.active = index }, start() { if (!this.autoplay && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) this.autoplay = setInterval(() => this.next(), 6500) }, stop() { clearInterval(this.autoplay); this.autoplay = null }, init() { this.start() } }" @keydown.arrow-right.prevent="stop(); next()" @keydown.arrow-left.prevent="stop(); previous()" @mouseenter="stop()" @mouseleave="start()" @focusin="stop()" @focusout="start()" tabindex="-1">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-5" data-home-reveal>
            <div>
                <h2 id="explore-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Explore PSA.</h2>
            </div>
            <div class="flex items-center gap-2" aria-label="Explore PSA convention slides">
                <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[var(--line)] text-lg text-[var(--ink)] transition hover:border-[var(--accent)] hover:text-[var(--accent)] focus-visible:outline-offset-4" @click="stop(); previous()" aria-label="Previous convention card">←</button>
                <button type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-[var(--line)] text-lg text-[var(--ink)] transition hover:border-[var(--accent)] hover:text-[var(--accent)] focus-visible:outline-offset-4" @click="stop(); next()" aria-label="Next convention card">→</button>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 min-[901px]:grid-cols-[minmax(0,1.55fr)_minmax(16rem,.75fr)] min-[901px]:grid-rows-2" data-home-grid>
            <div class="relative min-h-[30rem] overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] shadow-[0_18px_45px_rgba(31,67,105,.08)] sm:col-span-2 min-[901px]:col-span-1 min-[901px]:row-span-2">
                @foreach ($conventionSlides as $index => $slide)
                    <a href="{{ $slide['href'] }}" x-show="active === {{ $index }}" x-transition:enter="motion-reduce:transition-none transition duration-300 ease-out" x-transition:enter-start="motion-reduce:transform-none motion-reduce:opacity-100 translate-x-4 opacity-0" x-transition:enter-end="motion-reduce:transform-none motion-reduce:opacity-100 translate-x-0 opacity-100" x-transition:leave="motion-reduce:transition-none transition duration-200 ease-in absolute inset-0" x-transition:leave-start="motion-reduce:transform-none motion-reduce:opacity-100 translate-x-0 opacity-100" x-transition:leave-end="motion-reduce:transform-none motion-reduce:opacity-100 -translate-x-4 opacity-0" class="group grid h-full min-h-[30rem] grid-cols-1 overflow-hidden" @if ($index !== 0) x-cloak @endif aria-label="Open {{ $slide['eyebrow'] }}">
                        <span class="relative flex h-[clamp(18rem,45vw,24rem)] items-center justify-center overflow-hidden bg-[#102e4a] p-3 min-[901px]:h-[clamp(16rem,28vw,22rem)] sm:p-8">
                            <picture class="block h-full w-full">
                                @if ($slide['mobile_image'])
                                    <source media="(max-width: 639px)" srcset="{{ $slide['mobile_image'] }}">
                                @endif
                                <img class="h-full w-full object-contain transition-transform duration-700 motion-safe:group-hover:scale-[1.02]" src="{{ $slide['image'] }}" alt="{{ $slide['alt'] }}" width="{{ $slide['width'] }}" height="{{ $slide['height'] }}" loading="lazy" decoding="async">
                            </picture>
                        </span>
                        <span class="flex flex-col justify-center bg-[var(--surface)] p-5 sm:p-10">
                            <span class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--accent)]">{{ $slide['eyebrow'] }}</span>
                            <span class="mt-4 max-w-lg text-[clamp(1.8rem,8vw,3.6rem)] font-semibold leading-[1.02] tracking-[-.05em] text-[var(--ink)]">{{ $slide['title'] }}</span>
                            <span class="mt-5 max-w-lg text-base leading-relaxed text-[var(--muted)]">{{ $slide['description'] }}</span>
                            <span class="mt-8 inline-flex min-h-12 w-fit items-center gap-3 rounded-full bg-[#e79225] px-6 py-3 text-sm font-bold text-[#102e4a] shadow-[0_10px_24px_rgba(231,146,37,.28)] transition group-hover:bg-[#f2a43b] group-hover:shadow-[0_12px_28px_rgba(231,146,37,.36)]">Explore {{ $slide['eyebrow'] }} <span aria-hidden="true" class="text-lg transition-transform group-hover:translate-x-1">→</span></span>
                        </span>
                    </a>
                @endforeach
            </div>

            <a href="{{ route('office-and-board') }}" aria-label="View Officers and Board" class="group relative flex min-w-0 min-h-[15rem] flex-col justify-between overflow-hidden rounded-lg bg-[var(--leadership-card)] p-6 text-[var(--leadership-on)] shadow-[0_18px_45px_rgba(31,67,105,.12)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_55px_rgba(31,67,105,.2)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] sm:p-8">
                <span class="absolute -right-12 -top-16 h-40 w-40 rounded-full border border-white/20 bg-white/10 transition-transform duration-500 group-hover:scale-110" aria-hidden="true"></span>
                <span class="relative flex h-14 w-14 items-center justify-center rounded-full border border-white/40 bg-white/15 transition-transform duration-500 group-hover:scale-105" aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3.5 19a5.5 5.5 0 0 1 11 0"/>
                        <circle cx="17" cy="9" r="2.25"/>
                        <path d="M15.5 15.5a4.5 4.5 0 0 1 5 3.5"/>
                    </svg>
                </span>
                <span class="relative">
                    <span class="text-xs font-semibold uppercase tracking-[.18em] text-white/90">Leadership</span>
                    <span class="mt-3 block text-2xl font-semibold tracking-[-.03em]">Officers and Board</span>
                    <span class="mt-2 block text-sm leading-relaxed text-[var(--leadership-on)]">The people guiding the society forward.</span>
                    <span class="relative mt-4 inline-flex items-center gap-2 text-sm font-bold text-[var(--leadership-on)]">View leadership <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span></span>
                </span>
            </a>

            <a href="{{ route('chapter-presidents') }}" aria-label="View Chapter Presidents" class="group relative flex min-w-0 min-h-[15rem] flex-col justify-between overflow-hidden rounded-lg bg-[var(--chapter-card)] p-6 text-[var(--chapter-on)] shadow-[0_18px_45px_rgba(31,67,105,.12)] transition duration-300 hover:-translate-y-1 hover:shadow-[0_24px_55px_rgba(31,67,105,.2)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] sm:p-8">
                <span class="absolute -bottom-16 -right-10 h-40 w-40 rounded-full border border-white/25 bg-white/10 transition-transform duration-500 group-hover:scale-110" aria-hidden="true"></span>
                <span class="relative flex h-14 w-14 items-center justify-center rounded-full border border-white/40 bg-white/15 transition-transform duration-500 group-hover:scale-105" aria-hidden="true">
                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 10.5 12 4l8 6.5v8.5H4z"/>
                        <path d="M8 19v-5h8v5M9 10h.01M12 10h.01M15 10h.01"/>
                    </svg>
                </span>
                <span class="relative">
                    <span class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--chapter-on)]">Community</span>
                    <span class="mt-3 block text-2xl font-semibold tracking-[-.03em]">Chapter Presidents</span>
                    <span class="mt-2 block text-sm leading-relaxed text-[var(--chapter-on)]">Local leadership across the PSA community.</span>
                    <span class="relative mt-4 inline-flex items-center gap-2 text-sm font-bold text-[var(--chapter-on)]">View chapters <span aria-hidden="true" class="transition-transform group-hover:translate-x-1">→</span></span>
                </span>
            </a>
        </div>

        <div class="mt-5 flex items-center justify-between gap-4" aria-live="polite">
            <p class="text-sm font-semibold text-[var(--muted)]"><span x-text="active + 1"></span> / {{ count($conventionSlides) }}</p>
            <div class="flex items-center gap-2">
                @foreach ($conventionSlides as $index => $slide)
                    <button type="button" class="grid h-11 w-11 place-items-center" @click="stop(); go({{ $index }})" aria-label="Show {{ $slide['eyebrow'] }} slide"><span class="block h-2 rounded-full bg-[var(--line)] transition-all" :class="active === {{ $index }} ? 'w-8 bg-[var(--accent)]' : 'w-2'"></span></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
