@if ($galleryPhotos->isNotEmpty())
    <section class="home-section bg-[var(--surface)] text-[var(--ink)]" aria-labelledby="home-gallery-title">
        <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
            <div data-home-reveal class="mb-10 flex flex-wrap items-end justify-between gap-5 border-b border-[var(--line)] pb-7">
                <div>
                    <h2 id="home-gallery-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Moments from the society.</h2>
                    <p class="mt-4 max-w-2xl text-lg text-[var(--muted)]">A glimpse of the people, learning and connection behind our work.</p>
                </div>
                <a href="{{ route('gallery') }}" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline underline-offset-4">Explore the gallery <span aria-hidden="true" class="ml-2">↗</span></a>
            </div>

            <div class="grid auto-rows-[10rem] grid-cols-2 gap-3 sm:auto-rows-[12rem] sm:gap-4 lg:grid-cols-4" data-home-reveal>
                @foreach ($galleryPhotos as $photo)
                    @php
                        $photoLabel = $photo->title ?: implode(' · ', array_filter([
                            $photo->album?->title ?: 'PSA Gallery',
                            $photo->category?->name ?: 'Society moments',
                            str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT),
                        ]));
                    @endphp
                    <a href="{{ route('gallery', ['photo' => $photo->id]) }}" class="group relative min-h-0 overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)] {{ $loop->first ? 'col-span-2 row-span-2' : '' }}" aria-label="View {{ $photoLabel }} in the photo gallery">
                        <img src="{{ $photo->url($loop->first ? 'original' : 'thumbnail') }}" alt="{{ $photo->alt_text ?: $photoLabel }}" width="{{ $photo->width }}" height="{{ $photo->height }}" class="h-full w-full object-cover transition duration-700 ease-out group-hover:scale-105" loading="{{ $loop->first ? 'eager' : 'lazy' }}" decoding="async">
                        <span class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent p-4 pt-10 text-sm font-semibold text-white opacity-0 transition duration-300 ease-out group-hover:opacity-100 group-focus-visible:opacity-100 max-sm:opacity-100">
                            <span class="block truncate">{{ $photoLabel }}</span>
                            @if ($photo->album)
                                <span class="mt-1 block truncate text-xs font-normal text-white/75">{{ $photo->album->title }}</span>
                            @endif
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endif
