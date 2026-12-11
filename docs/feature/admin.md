# Admin feature

## Access and accounts

Authorized administrators sign in at `/admin/login` to use the Filament administration panel at `/admin`. The panel provides event management and a unified convention attendee workspace for certificate activity. There is no public administrator registration.

Create an administrator from an authorized terminal connected to the intended database:

```bash
php artisan make:filament-user --panel=admin
```

The command prompts for a name, unique email address, and password. It creates a normal record in the application's `users` table; no separate administrator table or `is_admin` flag is required. Local accounts exist only in their configured database.

## Management

Administrators can create and update events, manage their publication status, feature and order them, upload posters, and remove events. Poster files use the existing private event-poster storage. Only published events appear on the public homepage; see [featured events](featured-events.md).

The unified convention attendee screen supports editing member and nonmember records, importing CSV files, preparing certificates, and reviewing successful and failed certificate activity from each attendee row. See [Annual convention](annual-convention.md) for import and matching limitations.

## Deployment

Configure the intended database and private poster storage. Back up the database before migrations or imports; do not run `migrate:fresh` against real data. Filament assets are published by Composer's post-autoload hook; `php artisan filament:assets` can publish them manually. Never commit credentials or share passwords.
