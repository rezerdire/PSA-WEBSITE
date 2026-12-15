# Photo Gallery

## Objective
Build a dynamic PSA event gallery, independent of the legacy application.

## Legacy Reference
See `docs/feature/photos-reference.md`. Preserve verified functionality, not legacy design. Legacy URLs are historical references, not runtime dependencies.

## Public Gallery
- Published event albums with covers and year filtering.
- Optional event days and category filters.
- Responsive CSS masonry grid supporting portrait and landscape photos.
- Lazy loading, paginated progressive loading, and fullscreen lightbox with keyboard navigation and download.
- Accessible keyboard controls, mobile-friendly controls, and loading/empty states.

## Filament
The `Photo Gallery` resource is the single administration module.
- Album CRUD includes cover, date, slug, ordering, draft/published status, and publication timestamp.
- Days, categories, and photos are managed as album relation managers.
- Photos support bulk upload, metadata edits, taxonomy assignment, ordering, and deletion.
- The list page provides a folder import action with dry-run support.

## Import workflow
Place legacy folders under `storage/app/private/gallery-import/`, then inspect or import them:

```text
php artisan gallery:import --preview
php artisan gallery:import --dry-run
php artisan gallery:import
```

The importer recursively detects top-level albums plus optional day/category levels, validates image types, preserves source files, deduplicates by SHA-256 checksum, creates albums as drafts, and queues WebP display/thumbnail variants. Import paths are constrained to the configured private import root.

## Data and Storage
- Album has many photos, days, and categories; photo day/category are optional.
- `gallery_albums`, `gallery_days`, `gallery_categories`, and `gallery_photos` store relative asset paths and metadata.
- Originals and generated variants use the configured persistent gallery disk under `gallery/originals/` and `gallery/variants/`.
- Deleting a photo or album removes only paths owned by that record.

## UI/UX
Premium PSA-branded editorial layout, bento album cards, masonry photo grids, subtle global scroll animations, reduced-motion support, and a dark lightbox.

## Constraints
- Follow AGENTS.md, applicable skills, and existing Laravel/Blade/Livewire/Tailwind/Filament conventions.
- Reuse components; avoid hardcoded content, unnecessary dependencies, and N+1 queries.
- Preserve legacy URLs or implement permanent redirects.
- Do not commit imported photos to Git.

## Acceptance Criteria
- Admin manages and publishes galleries without code changes.
- Visitors browse, filter, preview, and download published photos.
- Draft content is not publicly accessible.
- Large galleries load efficiently across devices.
- Authorization, uploads, filters, publishing, and redirects are tested.
