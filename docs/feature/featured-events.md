# Featured events and programs

The homepage displays published events after the cinematic hero. Featured events appear first; within each group, lower display-order values appear first. The first published event leads the section. If no events are published, the section is hidden. Dates and deadlines do not automatically change publication status.

## Administration

Visit `/admin/login` and sign in with an explicitly provisioned administrator account. Administrators can create or edit an event, replace its poster, set its status to draft, published or archived, and delete it. Draft and archived events and their poster URLs are not public. Deletion removes the event and its stored posters.

An event requires a title and category. Dates, location, description, poster and CTA are optional; a poster requires descriptive alternative text, and a CTA requires both its label and an HTTP(S) URL. Posters must be JPEG, PNG or WebP, at most 10 MB and 25 megapixels. The original is retained for the full-poster dialog; an uncropped WebP variant is generated for the page.

## Infrastructure

Production requires a durable external MySQL database and private S3-compatible object storage. Configure these Vercel environment variables without committing their values:

- `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- `SESSION_DRIVER=database` and `CACHE_STORE=database` for shared sessions and login rate limits.
- `EVENT_POSTERS_DISK=s3` and `LIVEWIRE_TEMPORARY_FILE_UPLOAD_DISK=s3`.
- `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, and where necessary `AWS_ENDPOINT` and `AWS_USE_PATH_STYLE_ENDPOINT`.
- A stable `APP_KEY`, the public `APP_URL`, and `APP_DEBUG=false`.

The container installs PHP GD and EXIF and the application uses Laravel's S3 adapter. Keep the bucket private. Configure its CORS to allow the application origin to make Livewire temporary-upload requests, and configure the `livewire-tmp/` lifecycle to expire temporary uploads after 24 hours. Confirm access policies, HTTPS, backups and costs with the infrastructure owner.

After approval and database backup, run `php artisan migrate --force` once as a controlled release step, not at container startup. Provision each administrator from an authorized environment connected to that database with `php artisan events:create-admin`; the command prompts for the password without displaying it. Do not expose this command as a public endpoint. Configure database and bucket credentials before deploying this feature; the old stateless Vercel defaults cannot support it.

Locally, `.env.example` uses the private `local` disk for posters and Livewire temporary files. Tests use an isolated in-memory SQLite database and fake storage.
