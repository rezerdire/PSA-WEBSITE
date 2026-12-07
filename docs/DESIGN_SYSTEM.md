# Design system

## Implemented foundation

The mobile-first homepage uses semantic light and dark CSS tokens and a full-screen operating-room video hero. GSAP ScrollTrigger coordinates three verified content stages and scroll-driven seeking. The first-frame poster and all content remain available without animation or with reduced motion. A visible skip link bypasses the sequence. Instrument Sans remains the existing Vite-configured typeface.

Below-hero sections use a mix of editorial image-and-text layouts, asymmetric destination tiles and contrasting navy and semantic-theme surfaces. Contact details use accessible SVG icons, telephone and email links, and a lazily loaded, titled map.

`resources/views/components/layout.blade.php`, `site-header.blade.php` and `site-footer.blade.php` provide shared structure. The sticky pill header uses native `details`/`summary` for mobile navigation and dropdowns. A button switches theme, stores the preference locally when storage is available, and otherwise follows the initial system preference. Links and controls have visible keyboard focus; the skip link leads to the main landmark. Reduced-motion preferences disable decorative transitions and smooth scrolling.

Mobile layouts require safe-area-aware navigation, 44px touch targets, readable 16px body text, portrait-specific composition, no horizontal overflow and reduced-motion support. Browser, assistive-technology and real-device testing remain required.

This is the initial implemented system, not a claim of WCAG conformance. Verify accessibility and responsive behavior in representative browsers and assistive technology. Reassess font loading, content rights and navigation as additional pages are built.
