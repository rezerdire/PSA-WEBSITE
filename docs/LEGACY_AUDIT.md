# Legacy audit

## Scope and evidence

Read-only static inspection of `C:/Users/PSA3/OneDrive/Desktop/laravel/PSA-WEBSITE-V2`; no production database, environment secrets, personal records, or legacy modifications. Findings are source evidence, not confirmation of deployed behavior or current content. Audit is preliminary and must be expanded.

## Observed functionality

- `routes/web.php`: organizational pages, membership, convention registration and evaluation, CME, event pages, gallery, workshop and booth routes. Registration PDF and QR-batch exports are inside `web` and `auth` middleware; resource-level authorization still requires review. The mid-year route appears twice; determine effective behavior rather than reproducing it.
- `app/Models/Registration.php`: pending, approved, rejected statuses; registration belongs to a member via PSA identifier; QR send and batch-recipient relationships. Verify transitions and all business rules in UI/actions.
- `app/Models/Member.php`: member belongs to chapter and membership type; has hospitals, registration, picture and QR relationships. `app/Models/BoothAttendance.php`: visit belongs to member and booth. `app/Models/GalleryDay.php`: day belongs to event and has categories. Migrations under `database/migrations` are schema evidence only; deployed schema is unknown.
- `app/Http/Controllers/AnnualConventionEvaluationController.php`, `config/convention.php`, and `README.md`: evaluation eligibility looks up a master list and checks a configured response CSV; certificates and event-specific admin capabilities exist. Confirm policy, security and external service ownership. Legacy README says booth check-in is closed for that event; historical closure is not a future product rule.
- `app/Filament/Resources` contains member, registration, workshop, booth, master-list and certificate-attempt administration; `app/Services` includes QR, ID cards, imports/exports and certificates. `app/Jobs` and README describe queued messaging. Inventory does not prove each workflow is operational or required.
- `composer.json` declares Laravel 12, Filament 5, Livewire 4, PDF, QR and image libraries. These are legacy implementation details, not approved dependencies for the new system.

## Preserve vs reconsider

Preserve verified official identity, relevant approved information, essential business intent and workflows. Reimagine all layout, visual design, navigation and frontend; evaluate each workflow and integration independently. Do not copy templates or treat historical event content or implementation as a requirement.

## Risks and outstanding work

Trace validation, permissions, registration transitions, workshop capacity, QR, certificate authorization, jobs, imports/exports and external integrations in detail; inspect relationships and migration history without production data. Confirm branding rights, currentness, owners, consent, retention, data quality, source-of-truth and access to approved sanitized migration samples. `public` includes files that may contain personal data: do not copy or publish them without review. See `CONTENT_INVENTORY.md` and `FUNCTIONAL_REQUIREMENTS.md`.
