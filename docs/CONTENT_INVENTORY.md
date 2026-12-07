# Content inventory

**Status: source inventory only; content currency, ownership, permissions and migration approval are unverified.** Paths are relative to the read-only legacy repository identified in `LEGACY_AUDIT.md`. No personal records were extracted.

| Category | Source evidence | Migration disposition |
|---|---|---|
| Organizational information | `routes/web.php`, `resources/views/pages/AboutUs` | Review and verify office, board, chapters, history and subspecialty information with PSA. |
| Official identity candidate | `public/Images/PSA_LOGO.png` | Verify official version, permissions and usage constraints before use. |
| Membership information | `routes/web.php`, `resources/views/components/membership` | Confirm content, forms, eligibility and authoritative owner. |
| Events and CME | `routes/web.php`, `resources/views/pages/CME`, `resources/views/pages/RecentEvent` | Classify historical vs current; verify dates, program and publication rights. |
| Event gallery and imagery | `resources/views/pages/Gallery`, `public/Images/gallery`, `app/Models/GalleryEvent.php` | Audit captions, consent, rights and available image data before publication. |
| Documents and event assets | legacy `public` and `resources/certificates` | Inventory individually and check currentness, privacy and rights; no bulk copying. |
| Registration, workshop and certificate content | `resources/views/emails`, `resources/views/pdf`, `app/Models/Registration.php` | Review text and workflows, not presentation; confirm retention and event relevance. |
| News and announcements | Home and recent-event source views | Existence of a dedicated news system and current content remain unverified. |

Detailed content records, ownership, last review, sensitivity, disposition and redirects remain to be established with authorized PSA stakeholders.

The homepage event highlights use the legacy `resources/views/components/recent-events.blade.php` and its associated artwork as content sources. The Research Forum and Interesting Case Competition submission deadlines are historical. SIM Wars dates conflict between that component and `public/Images/event-cover-photo/SIMWARS-CP.jpg`; the review program year also conflicts with its artwork. Confirm those details before publication.

The 58th Annual Convention and Postgraduate Course is listed as a past event using dates and venue from legacy `resources/views/pages/CME/convention.blade.php`; its public convention link follows the existing homepage convention destination.
