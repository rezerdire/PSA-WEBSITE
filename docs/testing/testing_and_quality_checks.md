# Testing & Quality

## Testing
- Unit test calculations and business rules.
- Feature test database operations, routes, validation, and authorization.
- Test Livewire state/submissions and Alpine interactions where supported.
- Cover edge cases, duplicates, invalid inputs, and permission boundaries.
- Use factories, synthetic data, and isolated test databases.
- Never run destructive tests against production.

## Cleanup
- Delete temporary test files, diagnostic Actions, routes, scripts, and views after use.
- Remove debug statements, temporary data, and unused imports.
- Retain permanent automated tests and production code.
- Never commit temporary diagnostic artifacts.

## Verification

```bash
php artisan test
./vendor/bin/pint --test
npm run build
php artisan route:list
```

- Windows: `vendor\bin\pint.bat --test`.
- Run configured lint/static analysis when applicable.
- Never bypass failing tests or claim unverified success.
- Report failures, skipped checks, and blockers.
- Ensure no regressions or temporary artifacts remain.
