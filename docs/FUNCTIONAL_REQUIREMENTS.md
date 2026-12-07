# Functional requirements

**Status: candidates from legacy source; retention and detailed behavior require approval.** Source paths below refer to the read-only legacy repository described in `LEGACY_AUDIT.md`.

| Candidate | Evidence | Status and questions |
|---|---|---|
| Organizational and membership information | `routes/web.php` | Verify current content, owners, and membership application process. |
| Convention registration and status | `routes/web.php`, `app/Models/Registration.php`, `app/Filament/Resources/Registrations` | Pending/approved/rejected statuses exist; verify transitions, eligibility, payment and notifications before retention. |
| Workshops | `routes/web.php`, `app/Models/WorkshopRegistration.php`, `app/Filament/Resources/Workshops` | Verify availability, capacity, eligibility, and registration rules. |
| Evaluation and certificates | `app/Http/Controllers/AnnualConventionEvaluationController.php`, `README.md` | Legacy checks an ID and response sheet; determine if future events need it and confirm security and eligibility requirements. |
| Member and administrator management | `app/Models/Member.php`, `app/Filament/Resources/Members` | Verify roles, access and data lifecycle; do not infer authorization from a UI resource. |
| Booth visits and QR | `app/Models/BoothAttendance.php`, `README.md` | Legacy event check-in is documented as closed; decide future need and retention. |
| Gallery and event information | `routes/web.php`, `app/Models/GalleryDay.php` | Confirm publication rights and current relevance. |
| Messaging, import/export | `app/Services`, `app/Jobs`, `README.md` | Establish recipients, consent, external services, operational controls and retention. |

No row is an approved specification; trace validation, permissions, failure handling, integrations and acceptance criteria before implementation.
