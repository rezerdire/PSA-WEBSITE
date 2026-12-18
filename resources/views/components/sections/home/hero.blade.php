<section class="cinematic-hero relative bg-[#071824] text-white" aria-labelledby="hero-title">
    <div class="cinematic-frame relative grid min-h-[100svh] items-center overflow-hidden">
        <div class="cinematic-media pointer-events-none absolute inset-0" aria-hidden="true">
            <img class="absolute inset-0 h-full w-full object-cover object-center max-[600px]:object-[53%_center]" src="{{ asset('video/hero-operating-room-poster.jpg') }}" alt="" width="1280" height="720">
            <video class="cinematic-video absolute inset-0 h-full w-full object-cover object-center max-[600px]:object-[53%_center]" muted autoplay loop playsinline preload="auto" poster="{{ asset('video/hero-operating-room-poster.jpg') }}">
                <source src="{{ route('hero-video') }}" type="video/mp4">
            </video>
        </div>
        <div class="cinematic-content relative z-10 mx-auto w-[min(1200px,calc(100%-3rem))] py-28 text-center max-[600px]:w-[calc(100%-2rem)] max-[600px]:py-24">
            <div class="cinematic-stage mx-auto max-w-[850px] py-8">
                <h1 id="hero-title" class="mx-auto mb-6 text-[clamp(2.7rem,5.1vw,5rem)] leading-[1.07] font-medium tracking-[-.035em] text-balance max-[600px]:text-[clamp(2.35rem,9vw,3.4rem)]">Together for safer anesthesia care.</h1>
                <p class="mx-auto max-w-[34rem] text-[clamp(1.05rem,1.4vw,1.2rem)] leading-[1.7] text-[#eef6fd]">The Philippine Society of Anesthesiologists is the national professional society for anesthesiologists in the Philippines.</p>
                <p class="mt-5 text-xs font-semibold uppercase tracking-[.18em] text-[#cfe5f7]">Established 1951 <span aria-hidden="true">·</span> National professional society</p>
                <div class="mt-8 flex items-center justify-center gap-6 max-[600px]:flex-col max-[600px]:gap-4">
                    <a class="inline-flex min-h-[50px] items-center justify-center gap-3 rounded-full bg-white px-5 py-3 text-sm font-bold text-[#102e4a] hover:bg-[#e2f2ff]" href="{{ route('membership-form.download') }}" download="PSA Membership Form.pdf" title="Download the fillable PSA membership form PDF"><svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14" /></svg><span>Download membership form</span><span class="rounded-full border border-current/30 px-2 py-0.5 text-xs uppercase tracking-[.12em]">PDF</span></a>
                    <a class="inline-flex min-h-11 items-center gap-4 font-bold hover:underline hover:underline-offset-4" href="#about">Get to know PSA <span aria-hidden="true">↓</span></a>
                </div>
                <p class="mx-auto mt-5 max-w-2xl text-sm leading-relaxed text-[#d6e8f5]">Fill out the PDF membership form, then contact the PSA Secretariat at <a class="font-semibold underline underline-offset-4" href="mailto:psainc_sec@yahoo.com">psainc_sec@yahoo.com</a> or call the office through the <a class="font-semibold underline underline-offset-4" href="#contact">listed phone numbers</a>.</p>
            </div>
            <div class="cinematic-stage mx-auto mt-8 max-w-[850px] py-8">
                <h2 class="mx-auto mb-6 text-[clamp(2.7rem,5.1vw,5rem)] leading-[1.07] font-medium tracking-[-.035em] text-balance max-[600px]:text-[clamp(2.35rem,9vw,3.4rem)]">Safe and quality anesthesia care.</h2>
                <p class="mx-auto max-w-[34rem] text-[clamp(1.05rem,1.4vw,1.2rem)] leading-[1.7] text-[#eef6fd]">In the interests of our members, their patients, and the nation.</p>
                <div class="mt-8 flex items-center justify-center gap-6 max-[600px]:flex-col max-[600px]:gap-4">
                    <a class="inline-flex min-h-[50px] items-center justify-center gap-3 rounded-full bg-white px-5 py-3 text-sm font-bold text-[#102e4a] hover:bg-[#e2f2ff]" href="{{ route('membership-form.download') }}" download="PSA Membership Form.pdf" title="Download the fillable PSA membership form PDF"><svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v12m0 0 4-4m-4 4-4-4M5 21h14" /></svg><span>Download membership form</span><span class="rounded-full border border-current/30 px-2 py-0.5 text-xs uppercase tracking-[.12em]">PDF</span></a>
                    <a class="inline-flex min-h-11 items-center gap-4 font-bold hover:underline hover:underline-offset-4" href="#about">Get to know PSA <span aria-hidden="true">↓</span></a>
                </div>
            </div>
        </div>
        <button class="cinematic-toggle absolute top-[calc(6.5rem+env(safe-area-inset-top))] right-[max(1.5rem,calc((100vw-1200px)/2))] z-20 inline-flex min-h-11 items-center gap-2 rounded-full border border-white/35 bg-[#071824]/55 px-4 py-2 text-xs font-semibold text-white shadow-[0_10px_30px_rgba(0,0,0,.18)] backdrop-blur-md transition hover:bg-[#071824]/75 focus-visible:outline-offset-4 max-[600px]:right-4" type="button" data-cinematic-toggle aria-label="Pause ambient video" aria-pressed="false">
            <svg data-cinematic-pause class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.25 4.5a1 1 0 0 1 1 1v9a1 1 0 1 1-2 0v-9a1 1 0 0 1 1-1Zm7.5 0a1 1 0 0 1 1 1v9a1 1 0 1 1-2 0v-9a1 1 0 0 1 1-1Z" /></svg>
            <svg data-cinematic-play class="hidden h-4 w-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M6.8 4.3a1 1 0 0 1 1.52-.86l6.75 4.2a1 1 0 0 1 0 1.72l-6.75 4.2A1 1 0 0 1 6.8 12.7V4.3Z" /></svg>
            <span data-cinematic-toggle-label>Pause video</span>
        </button>
        <div class="absolute bottom-[calc(5.5rem+env(safe-area-inset-bottom))] left-1/2 z-20 flex w-[min(1200px,calc(100%-3rem))] -translate-x-1/2 items-center justify-between gap-4 text-xs min-[901px]:bottom-[max(1.3rem,env(safe-area-inset-bottom))] max-[600px]:w-[calc(100%-2rem)]">
            <span class="cinematic-scroll flex items-center gap-2" aria-hidden="true">Scroll to explore <span>↓</span></span>
            <a class="inline-flex min-h-11 items-center underline underline-offset-4" href="#about">Skip cinematic introduction</a>
        </div>
    </div>
</section>
