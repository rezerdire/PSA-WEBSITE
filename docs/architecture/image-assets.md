# Image assets

## Static assets

Developer-managed images live under `public/images/` and are referenced with `asset()`:

- `branding/` — logos and identity marks.
- `hero/` — hero-specific still images and posters.
- `backgrounds/` — editorial, convention, and section imagery.
- `icons/` — reusable interface icons.
- `illustrations/` — diagrams and illustrated campaign assets.
- `placeholders/` — intentional fallback images.

Use lowercase kebab-case for new static directories and filenames. Existing legacy filenames remain where changing them would change approved content references.

## Dynamic assets

Administrator-uploaded files use Laravel's configured filesystem disks and store relative paths in the database.

Public dynamic images live under `storage/app/public/`:

- `conventions/`
- `events/`
- `organization/officers/`
- `organization/board-members/`
- `organization/committees/`
- `announcements/`
- `news/`
- `chapters/presidents/`
- `sponsors/`
- `gallery/originals/{album-slug}/`
- `gallery/variants/{album-slug}/`
Generate public URLs with `Storage::disk('public')->url($path)`. Do not store absolute URLs in database columns.

Private documents, including CVs and import workbooks, live under `storage/app/private/` and must be served through authorized controller actions or Filament's private disk configuration.

## Upload rules

- Validate image MIME types and file size in Filament and server-side workflows.
- Let Laravel/Livewire generate collision-resistant filenames; do not preserve untrusted client filenames for dynamic uploads.
- Keep replaced/deleted files synchronized with their owning model. Never delete a path unless the model owns it and it is not shared.
- Use WebP for optimized photographic derivatives when a workflow generates derivatives; preserve originals when the business workflow requires them.
- Provide explicit dimensions, lazy loading, and fallback states for rendered images.

## Migration notes

Legacy static images were grouped into the static directories. Chapter-president source photos were moved into `storage/app/public/chapters/presidents/` and the supplied workbook and biodata document were moved to the private import area. Existing legacy copies are retained under `chapters/presidents/legacy/` until their references are independently verified.
