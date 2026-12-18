<footer class="bg-[#102c48] pt-[4.5rem] text-[#e4effb]">
    <div class="mx-auto grid w-[min(1200px,calc(100%-3rem))] gap-8 max-[600px]:w-[calc(100%-2rem)] md:grid-cols-[2fr_1.3fr_1fr] md:gap-12" data-home-reveal>
        <div>
            <a class="text-[1.4rem] leading-tight font-bold text-white" href="{{ url('/') }}">Philippine Society of<br>Anesthesiologists</a>
            <p class="mt-4 leading-relaxed">Promoting safe and quality anesthesia care for the nation. <br>
                 A community of world-class Filipino medical professionals.</p>
        </div>
        <div>
            <h2 class="mb-4 text-base font-semibold text-white">Get in touch</h2>
            <a class="block underline underline-offset-4" href="mailto:psainc_sec@yahoo.com">psainc_sec@yahoo.com</a>
            <p class="mt-4 leading-relaxed">Room 102, PMA Building, 1100 North Ave,<br>Diliman, Quezon City, Metro Manila</p>
        </div>
        <div class="[&_a]:mb-3 [&_a]:block [&_a]:underline [&_a]:underline-offset-4">
            <h2 class="mb-4 text-base font-semibold text-white">Explore</h2>
            <a href="{{ route('convention.show') }}">Conventions</a>
            <a href="{{ route('office-and-board') }}">Officers and Board</a>
            <a href="{{ route('chapter-presidents') }}">Chapter Presidents</a>
            <a href="{{ route('announcements.index') }}">Announcements</a>
            <a href="{{ route('gallery') }}">Photo Gallery</a>
            <a href="{{ route('membership-form.download') }}" download="PSA Membership Form.pdf">Membership form</a>
        </div>
    </div>
    <div class="mx-auto mt-12 w-[min(1200px,calc(100%-3rem))] border-t border-[#70869b] py-6 text-sm max-[600px]:w-[calc(100%-2rem)]">Philippine Society of Anesthesiologists, Inc.</div>
</footer>
