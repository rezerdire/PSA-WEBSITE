# PSA Website 2027 — Agent Guidelines

## Objective
Build a modern, secure, accessible, and maintainable website for the Philippine Society of Anesthesiologists. Implement approved requirements only.

## Core Rules
- Inspect existing code and dependencies before changes.
- Follow Laravel conventions and installed package versions.
- Prefer simple, reusable, maintainable solutions.
- Avoid duplication, overengineering, and unnecessary dependencies.
- Preserve existing functionality unless changes are approved.
- Never fabricate organizational information or expose sensitive data.
- Obtain approval for major architecture, design, schema, dependency, and destructive changes.

## Mandatory Stack
- Laravel: application and business logic.
- Blade: presentation and reusable components.
- Tailwind CSS: primary styling and responsive layouts.
- Livewire: reactive server-side interactions.
- Alpine.js: lightweight client-side state.
- GSAP/ScrollTrigger: advanced client-side motion.
- Vite: frontend asset management.

Use Livewire's bundled Alpine; initialize it once. Keep continuous animations client-side. Prefer Tailwind utilities over custom CSS. Do not introduce competing frameworks without approval.

## Design
- Premium, original, human-centered institutional design.
- Minimal does not mean plain; avoid generic and repetitive layouts.
- Use Impeccable for frontend design and review.
- Support mobile-first layouts, light/dark themes, keyboard access, and reduced motion.
- Target WCAG 2.2 AA; verify conformance.
- Follow `docs/design/design.md`.

## Context Loading
- Use `docs/index.md` to locate relevant documentation.
- Load only task-relevant documents and skills.
- Avoid redundant reads and unnecessary context.
- Verify implementation against source code.
- Resolve conflicts with approved requirements before proceeding.

## Skills and Reviews
- Discover skills through `.omp/skills` and configured `.pi/skills`.
- Invoke applicable skills using `/skill:<name>`.
- Use `psa-architecture` for architecture and data decisions.
- Use `psa-quality-review` for quality and security reviews.
- Use `impeccable` for frontend design and refinement.
- Use Laravel, Livewire, Tailwind, and testing skills as applicable.
- Use Laravel Boost when available.
- Delegate focused reviews to reviewer agents when beneficial.
- Avoid duplicating skill and agent responsibilities.

## Workflow
1. Understand the task and inspect relevant context.
2. Identify risks, dependencies, and constraints.
3. Plan significant changes and obtain required approvals.
4. Implement the smallest complete solution.
5. Test and review affected functionality.
6. Remove temporary diagnostics; retain permanent tests.
7. Update affected documentation and report results.

## Definition of Done
- Approved requirements satisfied.
- Relevant tests and quality checks pass.
- Security, responsiveness, and accessibility verified where applicable.
- No known unintended regressions or temporary diagnostics.
- Documentation reflects significant changes.
- Failures, skipped checks, and blockers explicitly reported.

Follow `docs/testing/testing_and_quality_checks.md` for verification.
