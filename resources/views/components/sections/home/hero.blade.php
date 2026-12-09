<section class="cinematic-hero relative bg-[#071824] text-white" aria-labelledby="hero-title">
    <div class="cinematic-frame relative grid min-h-[100svh] items-center overflow-hidden">
        <div class="cinematic-media pointer-events-none absolute inset-0" aria-hidden="true">
            <img class="absolute inset-0 h-full w-full object-cover object-center max-[600px]:object-[53%_center]" src="{{ asset('video/hero-operating-room-poster.jpg') }}" alt="" width="1280" height="720">
            <video class="cinematic-video absolute inset-0 h-full w-full object-cover object-center max-[600px]:object-[53%_center]" muted playsinline preload="metadata" poster="{{ asset('video/hero-operating-room-poster.jpg') }}">
                <source src="{{ route('hero-video') }}" type="video/mp4">
            </video>
        </div>
        <div class="cinematic-content relative z-10 mx-auto w-[min(1200px,calc(100%-3rem))] py-28 text-center max-[600px]:w-[calc(100%-2rem)] max-[600px]:py-24">
            <div class="cinematic-stage mx-auto max-w-[850px] py-8">
                <h1 id="hero-title" class="mx-auto mb-6 text-[clamp(2.7rem,5.1vw,5rem)] leading-[1.07] font-medium tracking-[-.035em] text-balance max-[600px]:text-[clamp(2.35rem,9vw,3.4rem)]">Together for safer anesthesia care.</h1>
                <p class="mx-auto max-w-[34rem] text-[clamp(1.05rem,1.4vw,1.2rem)] leading-[1.7] text-[#eef6fd]">A community of anesthesiologists serving our members, their patients, and the nation.</p>
                <div class="mt-8 flex items-center justify-center gap-6 max-[600px]:flex-col max-[600px]:gap-4">
                    <a class="inline-flex min-h-[50px] items-center justify-center gap-4 rounded-full bg-white px-5 py-3 text-sm font-bold text-[#102e4a] hover:bg-[#e2f2ff]" href="https://www.psa-inc.org/Membership">Explore membership <span aria-hidden="true">↗</span></a>
                    <a class="inline-flex min-h-11 items-center gap-4 font-bold hover:underline hover:underline-offset-4" href="#about">Get to know PSA <span aria-hidden="true">↓</span></a>
                </div>
            </div>
            <div class="cinematic-stage mx-auto mt-8 max-w-[850px] py-8">
                <h2 class="mx-auto mb-6 text-[clamp(2.7rem,5.1vw,5rem)] leading-[1.07] font-medium tracking-[-.035em] text-balance max-[600px]:text-[clamp(2.35rem,9vw,3.4rem)]">Safe and quality anesthesia care.</h2>
                <p class="mx-auto max-w-[34rem] text-[clamp(1.05rem,1.4vw,1.2rem)] leading-[1.7] text-[#eef6fd]">In the interests of our members, their patients, and the nation.</p>
            </div>
            <div class="cinematic-stage mx-auto mt-8 max-w-[850px] py-8">
                <h2 class="mx-auto mb-6 text-[clamp(2.7rem,5.1vw,5rem)] leading-[1.07] font-medium tracking-[-.035em] text-balance max-[600px]:text-[clamp(2.35rem,9vw,3.4rem)]">A community of responsible anesthesiologists.</h2>
                <p class="mx-auto max-w-[34rem] text-[clamp(1.05rem,1.4vw,1.2rem)] leading-[1.7] text-[#eef6fd]">Connecting our profession in the pursuit of better care.</p>
            </div>
        </div>
        <div class="absolute bottom-[calc(5.5rem+env(safe-area-inset-bottom))] left-1/2 z-20 flex w-[min(1200px,calc(100%-3rem))] -translate-x-1/2 items-center justify-between gap-4 text-xs min-[901px]:bottom-[max(1.3rem,env(safe-area-inset-bottom))] max-[600px]:w-[calc(100%-2rem)]">
            <span class="cinematic-scroll flex items-center gap-2" aria-hidden="true">Scroll to explore <span>↓</span></span>
            <a class="inline-flex min-h-11 items-center underline underline-offset-4" href="#about">Skip cinematic introduction</a>
        </div>
    </div>
</section>
