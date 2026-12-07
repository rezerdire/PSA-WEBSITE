# Decisions

## Confirmed project constraints

- Greenfield redesign: preserve verified legacy purpose, relevant information and essential business logic, not legacy frontend or information architecture.
- Legacy is read-only; no production database access or exposure of sensitive information.
- Target WCAG 2.2 AA; actual conformance requires verification.

## Initial homepage

- User approved a modern, human-centered institutional direction, primarily for members and prospective members, and the legacy `public/Images` directory as the asset source.
- The initial homepage used Laravel, Blade and Vite. External links lead to current PSA pages until those services are rebuilt; deployment to the same domain requires an explicit migration and routing plan.
- Impeccable direction seeding was run with the Windows `.cmd` launcher; the user-approved direction takes precedence over the roll.
- The user approved the supplied operating-room footage and GSAP ScrollTrigger for the cinematic homepage hero. The original source is retained; a short-keyframe H.264 derivative and first-frame poster support seeking and fallback.
- Frontend standard: Blade and Tailwind for presentation, Livewire for server-side interactions, Livewire-bundled Alpine for local UI state, and GSAP/ScrollTrigger for advanced client-side animation. No competing frontend framework without approval.

## Pending decisions

Content and feature retention, current contact details, image publication rights, migration authorization and source of truth, hosting, wider application architecture, admin access, integrations and legacy-link cutover.
