# Membership Management

## Scope
Build a member portal, restricted Filament administration, profile-change approval, and manual bidirectional MySQL ↔ SQL Server synchronization. Preserve existing modules. SQL Server remains the authoritative membership source; MySQL serves the website.

Stack: Laravel 13, Livewire 4, Tailwind CSS 4, Alpine.js, Filament 5, MySQL. Use existing project conventions, Laravel Policies and Spatie Laravel Permission (if not already covered).

## Roles
- `super_admin`: full access, including roles and permissions.
- `membership_admin`: member records, account activation/suspension, change review and relevant audit logs.
- `data_sync_admin`: limited record access, import/export, reconciliation and conflict resolution.
- `member`: own portal and profile only.
- Roles may be combined; enforce permissions server-side for pages, records, actions and exports. Hide unauthorized navigation.

## Member Portal
- Custom responsive TALL interface: dashboard, profile, account settings, update history.
- Link one account to an existing member using verified ownership; never claim accounts by PSA ID alone.
- Support activation, login, logout, password recovery, verified authentication email and account security.
- Profile sections: personal, contact, professional, hospital affiliations, membership and photo.
- Editable via approval: contact details, address, hospital affiliations and photo.
- Verification required: legal name and PRC details.
- Read-only/admin-managed: PSA ID, chapter, membership status/type, fellow details, CME and balance.
- Keep authentication credentials separate from official membership contact data.

## Data Model
Reuse existing tables where compatible; avoid duplicate models.
- `users`: auth, nullable unique member link, account status.
- `members`: approved profile; preserve `member_id_no` as a string (leading zeros).
- `member_photos`: private storage reference, metadata, version; no image BLOBs in members.
- `member_hospitals`: multiple affiliations; stable record identity/mapping required for sync.
- `chapters`, `membership_types`: reference data.
- `member_change_requests`, `member_change_request_items`: member, entity/field, old/new values, reviewer, reason, timestamps.
- `sync_batches`, `sync_batch_items`: direction, change IDs, status, results, timestamps.
- RBAC and activity logs: reuse existing implementations.

## Approval
1. Save proposed changes separately; show pending values/status to the member without overwriting approved records.
2. Filament displays old vs proposed values; supports per-field approval/rejection and rejection reasons.
3. Approve atomically after checking the original value/version; update MySQL and create an exportable change. Reject without modifying approved data.
4. Prevent stale or overlapping edits from silently overwriting changes. Notify members of decisions and retain history.

## Filament Modules
- Membership: Members, Member Accounts, Change Requests, Activity Logs. `membership.edit` grants member-record editing; `membership.account.edit` grants member-account status editing. Both administrator edit flows record actor identity and before/after values in the member activity history.
- Data Management: Synchronization (imports, exports, conflicts, batch history).
- Dashboard: member/account totals, pending reviews, unsynchronized changes and failures.
- Maintain existing navigation and module access.

## Migration & Synchronization
- Map SQL Server `dbo.member`, `dbo.member_hospital`, `dbo.chapters` and verified membership-type reference data to MySQL.
- Import only necessary fields; preserve legacy column mapping and string IDs. Extract `mem_pic` to private storage; use thumbnails and lazy loading.
- SQL Server computed fields (`old_id`, `psa_mem_stat`, `mem_age`, `mem_total_bal`, `cme_units`) are read-only when imported; never write them back.
- Inbound: upload CSV → validate/preview diff → confirm → apply new/changed records; protect pending and unsynced website changes.
- Outbound: export approved, unsynced field changes only. Format: `change_id,member_id_no,field_name,old_value,new_value`; include stable entity identity for related rows.
- Use CSV plus a controlled SQL Server staging/import script with allowlisted columns, typed/null-safe values, expected-old-value checks, transactions and per-item results. Never execute arbitrary uploaded SQL.
- Track approval separately from sync: pending/approved/rejected; awaiting export/exported/synchronized/conflict/failed. Mark synchronized only after verified SQL Server acknowledgment.
- Reconcile conflicts manually; prevent duplicate application with stable change/batch IDs. Queue large jobs, retain logs and support safe retries.
- No direct public SQL Server connection or automatic destructive imports.

## Security & Acceptance
- Verify account ownership; use least privilege, admin MFA, validation, rate limits, private files/exports and sensitive-data minimization.
- Audit account actions, reviews, imports, exports, conflicts and role changes; never export passwords.
- Test permission boundaries, member isolation, activation, pending vs approved profile, partial approval, rejection, leading-zero IDs, stale updates, conflict handling, duplicate imports and sync acknowledgment.
- Responsive, accessible UI; follow existing design system and avoid unnecessary dependencies.
- Before implementation: confirm allowed legacy fields/types, hospital identity mapping, photo write-back scope, exact CSV format and database ownership. Do not modify production SQL Server or import real data without approval.

## Implementation notes

- MySQL membership foundation, member activation, verified email access, member-owned profile change requests, approval conflict detection, custom RBAC, Filament member/change-review administration, and CSV synchronization workflows are implemented.
- Approved scope: import necessary personal, contact, professional, membership, chapter, and hospital data; exclude TIN, SSS, and GSIS; preserve string PSA IDs and computed source values as read-only; store photos privately in MySQL-backed storage; defer photo write-back.
- Hospital changes export only after a local affiliation is explicitly matched to a legacy identity.
- SQL Server remains manual CSV/staging only. Exact `dbo.member` and `dbo.member_hospital` column mappings still require DBA confirmation before enabling production writes.
- Local legacy export inspection/import: `members.csv` produced 5,360 members, `chapters.csv` produced 26 chapters, `hospitals.csv` produced 996 deduplicated reference hospitals, and `mem_pics.csv` produced 5,351 private photos; the remaining 9 source rows contained the literal `NULL` placeholder. The importer treats hospitals as reference-only and does not infer member affiliations. Use `membership:import-legacy-photos <mem_pics.csv> --execute` for the focused photo conversion, and `membership:export-legacy-photos <output.csv>` to produce the `member_id_no,mem_pic` SSMS staging contract with `0x`-prefixed hexadecimal JPEG data.
- Member account provisioning created 5,105 pending-activation accounts for members with unique emails. 58 duplicate-email rows and 197 missing-email members remain for manual identity resolution; no placeholder emails were created.
- Member verification uses a six-digit, ten-minute, hashed code delivered by email; verification links are not used. Codes are sent synchronously so a queue worker is not required. Activation attempts use a scoped IP/email limiter and return a form error with retry guidance instead of exposing a raw 429 page.
- The authenticated portal uses a responsive collapsible sidebar, contextual topbar, profile menu, dashboard, and URL-addressable sectioned account settings. Profile updates are submitted from Account Settings; contact and existing hospital affiliation changes remain approval-gated, profile photos require approval, and official personal, membership, and professional records remain read-only. Member activity is recorded through `ActivityLogService`; credential and OTP values are redacted, retention is configurable through `ACTIVITY_LOG_RETENTION_DAYS`, and administrators view history from the Members workflow only. Administrator edits from the Members resource are logged with actor identity and before/after values.
