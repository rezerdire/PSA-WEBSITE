# Architecture

## Principles
- Follow Laravel conventions and installed versions.
- Use feature-oriented, pragmatic Clean Architecture.
- Separate business logic from presentation.
- Preserve working functionality; refactor incrementally.
- Reuse components and abstractions; avoid duplication and overengineering.
- Require approval for new dependencies, schema changes, and destructive operations.

## Stack
- Blade: semantic rendering and reusable components.
- Tailwind: styling, design tokens, responsiveness.
- Livewire: server state, validation, authorization.
- Alpine: local UI state and interactions.
- GSAP: advanced client-side animations.
- Vite: asset bundling.
- No competing frontend frameworks without approval.

## Dependency Flow

```text
Blade / Tailwind / Alpine
        ↓
Livewire / Controller
        ↓
Action / Service
        ↓
Model / Infrastructure
        ↓
Database / API
```

## Responsibilities
- Controller: HTTP orchestration.
- Action: single business operation and transactions.
- Service: reusable workflows and integrations.
- Model: relationships, casts, scopes, persistence.
- Policy: resource authorization.
- Job: retryable background processing.
- DTO, Contract, Repository: only when justified.
- Infrastructure: external adapters.

## Folder Structure

```text
app/
├── Actions/{Feature}/
├── Services/{Feature}/
├── Http/{Controllers,Middleware,Requests,Resources}/
├── Livewire/
│   ├── PublicSite/{Feature}/
│   ├── Admin/{Feature}/
│   └── Forms/
├── Models/
├── Policies/
├── Jobs/
├── Data/
├── Enums/
├── Contracts/
└── Infrastructure/

resources/
├── css/app.css
├── js/
│   ├── app.js
│   ├── alpine/
│   └── animations/
└── views/
    ├── components/
    │   ├── layouts/             # page layouts
    │   ├── navigation/          # headers and navigation
    │   ├── sections/{feature}/  # feature-specific page sections
    │   ├── shared/              # site-wide components
    │   └── ui/                  # reusable primitives when needed
    ├── pages/                   # route-level views
    └── livewire/{feature}/      # Livewire views when needed

tests/
├── Feature/{Feature}/
└── Unit/{Feature}/
```

## Conventions
- Create directories only when needed.
- PHP: PascalCase classes, camelCase methods.
- Blade/JS: kebab-case filenames.
- Database: snake_case, plural tables.
- Routes: dot notation.
- Follow installed Livewire discovery conventions.
- Register additional route files explicitly.
- Keep business rules outside views, routes, controllers, and Livewire.
- Centralize authenticated member audit writes in `App\Services\ActivityLogService`; views and Filament tables consume read-only, permission-gated activity records.

## Operational Constraints
- Initialize Alpine once via Livewire ESM and Vite.
- Keep GSAP outside Livewire rendering.
- Preserve video Range support and poster fallbacks.
- Trust only required headers from trusted proxies.
- Use a stable `APP_KEY`; disable production debugging.
- Configure durable services for persistent state and asynchronous jobs.
- Require approval for production infrastructure changes.

## Audit trail
Member activity logs live in MySQL, retain actor/member/resource context, outcome, request metadata, and redacted permitted before/after values. `membership.audit.view` is required for the member activity workflow; legacy SQL Server schema and data remain untouched.

## Verification
- Enforce server-side validation and authorization.
- Protect secrets and sensitive data.
- Ensure accessibility, responsiveness, and efficient queries.
- Follow `decisions.md` and `../testing/testing_and_quality_checks.md`.
- Remove temporary diagnostic artifacts; retain permanent tests.
- Report actual verification results and blockers.
