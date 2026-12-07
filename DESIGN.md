# Design direction

The homepage opens with the supplied operating-room footage as a full-bleed cinematic background. Centered, verified society content progresses through three stages as the visitor scrolls. A floating glass navigation pill remains above the hero. Light and dark themes use different overlays without altering the source footage.

The video is paused and seeked by native scroll position through GSAP ScrollTrigger. The first frame is the poster and static fallback. Reduced-motion visitors receive the poster and all three content stages without scroll animation; a skip link leads directly to the following section. Mobile uses a shorter pinned sequence and portrait framing.

Frontend presentation uses Blade and Tailwind CSS with semantic theme variables. Alpine.js handles lightweight client state through Livewire's bundled runtime; GSAP and ScrollTrigger own the cinematic sequence. Use Livewire for interactions that need server-side state, validation or business logic, not for video frames.

The operating-room footage is user-supplied; confirm its publication rights and representation before launch. The logo originates from the approved legacy `public/Images` directory. Existing service links still point to the current PSA website and require a routing plan before deployment to the same domain.


- Minimal does not mean plain.
- Every section should have a distinct visual composition.
- Alternate editorial layouts, photography, bento grids, and contrasting surfaces.
- Use authentic PSA photography wherever appropriate.
- Maintain strong visual continuity between the cinematic hero and the remaining homepage.
- Prioritize visual hierarchy before decorative effects.
- Evaluate rendered designs, not just source code.

Below the hero, the homepage moves from a documentary workshop image into mission and vision panels, a journal feature, an editorial destination grid, historical events and a practical contact section. Photography is drawn from the approved legacy image directory; confirm consent and publication rights before launch. Entrance motion repeats when content re-enters while scrolling down, keeps content visible and is disabled for reduced-motion preferences.

Section cards use deep teal for emphasis, warm neutral and cool sea-glass surfaces for distinction, and theme-aware borders. The shared values use simple icon-led columns rather than nested tiles. Preserve the existing PSA blue for links and navigation; adjust surface tokens for dark mode instead of inverting the palette.

## Motion standards

The operating-room sequence remains the primary pinned story. Its transition into the society introduction pairs sequential headline lines with a photographic mask and restrained scroll-linked image movement. Mission and vision approach from opposite directions on wider screens; destination tiles enter as a short group on wider screens and individually on mobile. Other sections use quieter reveals so the editorial sequence remains the focal point.

Use GSAP and ScrollTrigger without intercepting native scrolling. Keep stagger delays short, animate transforms and opacity rather than layout, and avoid extra pinning on mobile. Preserve readable content without JavaScript and disable decorative motion for reduced-motion preferences. Motion reverses on return scrolling and must not prevent keyboard access or alter verified content.
