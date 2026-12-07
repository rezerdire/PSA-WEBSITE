# Architecture

**Status:** Laravel 13, Blade, Livewire 4, Tailwind CSS 4 and Vite are installed. The `/` route serves the `home` Blade view. Wider domain architecture remains unapproved.

## Frontend boundaries

- Blade components own presentational structure. Tailwind utilities are the primary styling system; semantic CSS variables and specialized video or animation styles remain centralized.
- Livewire is reserved for server-side state, validation and business interactions. No Livewire component is required for static homepage content.
- Alpine.js is supplied by Livewire's ESM bundle, started once via Vite using `@livewireScriptConfig`, for lightweight browser interactions. A separately installed `alpinejs` package is not imported; do not start a second runtime.
- GSAP and ScrollTrigger manage the cinematic video sequence on the client, outside Livewire's rendering lifecycle. Preserve a static reduced-motion and failed-video fallback.
- The user-supplied source video remains in `public/video`; its optimized derivative and first-frame poster serve the homepage.
- The cinematic video is delivered through Laravel's range-aware file response so local and deployed clients can seek. Proxies must forward HTTP Range headers; the hero falls back to its poster if a seek stalls.

## Proposal process

Evaluate domain boundaries, content management, authentication, authorization, sensitive data, events and integrations against verified requirements. Consider alternatives and operational cost; record approvals in `DECISIONS.md`. No automatic adoption of legacy Laravel 12, Filament, QR, PDF, or database designs.

## Open questions

Hosting, deployment, team operations, data ownership and migration access, admin roles, identity, retention, backups, integrations and performance targets.
