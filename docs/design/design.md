# Design

## Direction
- Premium, modern, human-centered institutional design.
- Minimal does not mean plain.
- Prioritize visual hierarchy and distinct section compositions.
- Alternate editorial layouts, photography, bento grids, and contrasting surfaces.
- Maintain visual continuity; evaluate rendered UI.

## Design System
- Mobile-first, responsive layouts.
- Semantic light/dark tokens; avoid hardcoded colors.
- Instrument Sans typography.
- PSA blue, deep teal, warm neutrals, sea-glass surfaces.
- Consistent spacing, typography, borders, and reusable components.
- Use authentic photography with publication rights.

## Homepage
- Full-bleed cinematic operating-room hero.
- Three scroll-driven content stages.
- Floating glass navigation pill.
- Theme-aware overlays and mobile portrait framing.
- Editorial introduction, mission/vision, journal, destinations, events, and contact.

## Motion
- GSAP/ScrollTrigger; preserve native scrolling.
- Animate transforms and opacity, not layout.
- Use restrained parallax, short staggers, and reversible reveals.
- Avoid excessive pinning, especially on mobile.
- Keep the hero as the primary motion focal point.
- Provide static and reduced-motion fallbacks.

## Accessibility
- Target WCAG 2.2 AA; verify conformance.
- Semantic markup, visible focus, skip links.
- 44px touch targets; 16px body text.
- Safe-area support; no horizontal overflow.
- Essential content accessible without JavaScript.
- Verify contrast, keyboard access, and responsive behavior.

## Portrait and Head-Cropping Rules
- Portraits use a fixed, documented frame with `object-fit: cover` and `object-position: top` by default; never use an unreviewed center crop for faces.
- Preserve visible headroom above the hairline and keep the eyes in the upper third of the frame.
- Use the same focal treatment in cards, dialogs, mobile layouts, and chapter-president surfaces.
- When the source image cannot preserve the head and shoulders in the frame, use `object-fit: contain` with a neutral surface rather than cropping the subject.
- Every new portrait must be checked at desktop card, mobile card, and profile-dialog sizes before release; fix the source asset or add an explicit per-image focal position when needed.
- Keep explicit `width` and `height` attributes on content images to prevent layout shifts.

## Interaction
- Reuse shared layouts and UI components.
- Persist theme preference; otherwise follow system preference.
- Desktop header dropdowns open on mouse hover as well as activation; touch and keyboard navigation remain available.
- Mobile quick navigation uses a fixed, safe-area-aware icon bar; the header menu retains the complete navigation.
- Follow `../architecture/architecture.md` for stack boundaries.

## Use a global animation system
Implement animation through the shared global motion system rather than isolated page-specific effects. Reuse existing animation tokens, GSAP/ScrollTrigger utilities, and reduced-motion safeguards so transitions, reveals, and interactive feedback remain consistent across the site.