# Admin feature

## Context

Authorized PSA administrators use the administration area to manage homepage events and programs. The current implementation provides event publishing only; other administrative capabilities and roles have not been approved.

## Access and accounts

- Sign in at `/admin/login`; successful sign-in normally opens `/admin`. The sidebar links to the dashboard and `/admin/events`. Administrators can switch between light and dark mode in the header.
- Only users marked as administrators can access event management. There is no public administrator registration.
- Create an account from an authorized terminal connected to the intended database:

  ```bash
  php artisan events:create-admin
  ```

  The command prompts for a name, unique email address, and password of at least 12 characters. It does not display the password while it is entered.
- Failed sign-in attempts are limited by email address and client IP. Signing out invalidates the session.

## Event management

Administrators can create and edit events, upload or replace posters, feature and order events, change their publication status, and delete events. Only published events appear on the public homepage. See [featured events](featured-events.md) for fields, poster requirements, publication behavior, and production storage configuration.

## Local and production setup

For local testing, configure `.env` to point to the intended local database, run `php artisan migrate`, create an administrator, and start the application with `php artisan serve`.

A local account exists only in its local database. Production requires a configured external database and private object storage; its administrator must be provisioned from an authorized environment connected to the production database. Production migrations require approval, a backup, and a controlled release step. Never commit credentials or share passwords.

## Implementation and verification

- Authentication: `app/Http/Controllers/AdminAuthController.php` and `resources/views/pages/admin/login.blade.php`.
- Account provisioning: `app/Console/Commands/CreateEventAdmin.php`.
- Event authorization: `app/Policies/EventPolicy.php`.
- Event management: `app/Livewire/Admin/Events/ManageEvents.php` and `resources/views/livewire/admin/events/manage-events.blade.php`.
- Relevant tests: `tests/Feature/EventAdminAuthTest.php` and `tests/Feature/ManageEventsTest.php`.
