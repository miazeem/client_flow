# Testing Rules

Use Pest for all tests.

## Required Practices

- Write feature tests for schema and workflow behavior.
- Use the separate SQLite test database only.
- Never refresh or drop the main `.env` database in tests.
- Keep tests focused on one behavior per file when possible.

## Existing Test Coverage

- `WorkspaceTenancyTest` verifies workspace defaults, unique membership, and invitation creation.
- `WorkspaceDomainSchemaTest` verifies the client, project, task, time entry, invoice, invoice item, and subscription chain.
- `TestUserSeederTest` verifies the login seed user exists and can authenticate.

## Good Assertions

- Use `assertModelExists()` for persisted models.
- Refresh models before asserting database defaults after create operations.
- Assert relationship links explicitly instead of relying on incidental state.
- Use exception assertions for unique constraints and invalid tenant access.

## Validation Flow

1. Run the narrowest relevant Pest file first.
2. Run Pint if PHP files changed.
3. Run `php artisan migrate:fresh --seed` after schema changes.
4. Expand to a broader test run only if the narrow run passes.

## Data Setup

- Prefer factories for auth users and member setup.
- Keep the seeded `test@example.com` login user available after fresh migrations.
- Avoid test data that depends on unrelated global state.
