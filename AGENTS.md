# PSA Website 2027 — Repository Guidelines

## Project Objective

Build a completely redesigned website for the Philippine Society of Anesthesiologists (PSA).

This project is a greenfield redesign with selective migration of existing content, functionality, and business requirements.

The legacy website is a reference for information and functionality only. It is not a reference for visual design, frontend architecture, page composition, or user experience.

## Legacy Website Rules

- Treat the legacy repository as read-only.
- Preserve verified organizational information, content, documents, official branding, business rules, and essential functionality.
- Identify all existing features before proposing replacements.
- Do not copy legacy Blade templates, CSS, JavaScript, page layouts, navigation components, or frontend structures.
- Do not assume that every legacy implementation must be retained.
- Do not modify the legacy repository.
- Document missing, outdated, conflicting, or unverified information.
- Never fabricate organizational information.

## Design Philosophy

- Create an original, modern, professional medical society website.
- Prioritize clarity, credibility, accessibility, and usability.
- Establish a distinctive visual identity consistent with PSA branding.
- Use the Impeccable skill for frontend design and design reviews.
- Avoid generic AI-generated interfaces.
- Avoid excessive gradients, glassmorphism, rounded cards, decorative elements, and unnecessary animations.
- Avoid repetitive card-based layouts when editorial layouts are more appropriate.
- Use intentional typography, whitespace, visual hierarchy, and composition.
- Ensure responsive layouts across desktop, tablet, and mobile.
- Mobile-first is mandatory: design portrait, tablet and desktop compositions intentionally; preserve 44px touch targets, safe-area insets, keyboard access, readable content and reduced-motion support.
- Immersive effects must retain a usable static fallback, respect motion preferences, and avoid background rendering when hidden or offscreen.
- The approved homepage hero uses the supplied operating-room footage with scroll-controlled playback, an accessible skip action and a static reduced-motion fallback; see DESIGN.md.
- Design for WCAG 2.2 AA accessibility.

## Development Standards

- Follow Laravel conventions and established project dependencies.
- Frontend stack: Laravel, Blade, Tailwind CSS, Livewire, Alpine.js, Vite and GSAP/ScrollTrigger. Do not introduce competing frontend frameworks without approval.
- Tailwind utilities are the primary styling system; reserve custom CSS for semantic tokens, complex motion, video rendering and browser compatibility.
- Use Blade for presentation, Livewire for server-side state and business interactions, and Livewire's bundled Alpine.js for lightweight browser state. Never duplicate Alpine installations.
- Keep frame-by-frame video and scroll animation client-side in GSAP; do not use Livewire requests for animation.
- Inspect composer.json and package.json before making technical decisions.
- Prefer reusable Blade components where appropriate.
- Maintain separation of concerns.
- Keep controllers focused and business logic appropriately organized.
- Use proper validation, authorization, and error handling.
- Never hardcode secrets or expose sensitive information.
- Do not access production databases or execute destructive migrations without explicit approval.
- Avoid unnecessary dependencies and overengineering.
- Write maintainable, testable, and production-ready code.

## Documentation

Read relevant documentation before implementing features:

- docs/LEGACY_AUDIT.md
- PRODUCT.md
- docs/REQUIREMENTS.md
- docs/CONTENT_INVENTORY.md
- docs/FUNCTIONAL_REQUIREMENTS.md
- docs/ARCHITECTURE.md
- docs/INFORMATION_ARCHITECTURE.md
- DESIGN.md
- docs/DESIGN_SYSTEM.md
- docs/DECISIONS.md
- docs/ROADMAP.md
- docs/PROGRESS.md

If documentation conflicts with the implementation or approved requirements, identify the conflict before proceeding.

## OMP Skills and Reviews

- OMP discovers project skills through `.omp/skills` and the configured `.pi/skills` directory. Invoke with `/skill:<name>`; `/impeccable` is not a native OMP command unless separately installed as a shortcut.
- Use `legacy-audit` for read-only legacy analysis; `psa-architecture` for architecture and data decisions; `psa-quality-review` for security, accessibility, responsive, code and QA reviews. Reuse `laravel-best-practices`, `testing-best-practices`, Livewire and Tailwind skills as applicable.
- Use `impeccable` for frontend design and review; preserve the installed skill. Its launcher failure on Windows is documented in `docs/PROGRESS.md`.
- Built-in `reviewer` and `security-reviewer` agents provide focused review when delegation is appropriate. Do not duplicate existing skill or agent responsibilities.

## Agent Workflow

1. Understand the requested task.
2. Inspect relevant files and documentation.
3. Load applicable skills.
4. Identify constraints, risks, and dependencies.
5. Propose a plan for significant changes.
6. Obtain approval before major architectural or design decisions.
7. Implement the approved solution.
8. Run relevant tests and verification.
9. Review accessibility, responsiveness, security, and maintainability.
10. Update project documentation and progress.

## Definition of Done

A task is complete only when:

- Approved requirements are satisfied.
- Relevant tests pass.
- No unintended regressions are introduced.
- The implementation follows the approved design system.
- Responsive behavior and accessibility are verified where applicable.
- Documentation reflects the actual implementation.
- Any unresolved issues are explicitly reported.

# LEGACY WEBSITE
- reference C:\Users\PSA3\OneDrive\Desktop\laravel\PSA-WEBSITE-V2


## Mandatory Frontend Architecture

- Tailwind CSS is the primary styling framework.
- Blade is the primary templating system.
- Livewire handles reactive server-side functionality.
- Alpine.js handles lightweight client-side interactions.
- GSAP handles advanced client-side animations.
- Vite manages frontend assets.
- Impeccable guides design refinement when available.
- Prefer reusable components over duplicated markup.
- Prefer Tailwind utilities over unnecessary custom CSS.
- Do not introduce competing frontend frameworks.
- Do not use Livewire for continuous animation or scroll events.
- Inspect existing dependencies before installing new ones.
- All implementations must support responsive design,
  accessibility, and light/dark mode.