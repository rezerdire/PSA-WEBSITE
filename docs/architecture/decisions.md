# Decisions

## Constraints
- Greenfield development based on approved requirements.
- Protect secrets, personal data, and production resources.
- Target WCAG 2.2 AA; verify conformance.

## Approved Design
- Modern, human-centered institutional website.
- Primary audience: members and prospective members.
- User-approved design overrides Impeccable-generated direction.
- Operating-room cinematic hero using GSAP/ScrollTrigger.
- Responsive, accessible, and consistent design system.

## Approved Technology
- Laravel, Blade, Tailwind CSS, Livewire, Alpine.js, Vite.
- GSAP/ScrollTrigger for advanced animations.
- Follow `architecture.md` for implementation standards.
- No competing frameworks without approval.

## Featured events
- Approved a database-backed homepage events section, with draft, published and archived states and administrator-managed posters.
- Approved an explicit administrator role, rate-limited login, shared database sessions and private S3-compatible poster storage for this feature. Production services and credentials must be provisioned separately.
- Approved the Laravel S3 filesystem adapter and PHP image extensions for uncropped poster variants.

## Pending
- Content and functional requirements.
- Authentication, authorization, and admin roles.
- Database design, storage, and hosting.
- Integrations, backups, retention, and performance targets.

## Rules
- Pending decisions are not approved requirements.
- Obtain approval before changing established decisions.
- Record significant approved decisions only.
