# ClientFlow

ClientFlow is a multi-tenant Laravel application for freelancing agencies. It is designed to manage workspaces, clients, projects, tasks, time tracking, invoices, and subscriptions with strict tenant isolation.

## Stack

- Laravel 13.4
- PHP 8.4
- PostgreSQL in production
- SQLite for tests only
- Livewire 3 and Volt 1
- Breeze 2
- Tailwind CSS 3
- Pest 4
- Laravel Boost for agentic development

## Current Domain Model

The workspace foundation is in place and uses UUID primary keys everywhere.

- `users` is the auth anchor and uses UUIDs.
- `workspaces` owns the tenant boundary.
- `workspace_members` tracks membership, role, and invite state.
- `workspace_invitations` stores invite tokens and acceptance metadata.
- `clients` belong to a workspace.
- `projects` belong to a workspace and client.
- `tasks` belong to a workspace and project.
- `time_entries` belong to a workspace, project, task, and user.
- `subscriptions` belong to a workspace and client.
- `invoices` belong to a workspace, client, optional project, and optional subscription.
- `invoice_items` belong to a workspace and invoice.

## Required Rules For Agents

- Use UUID primary keys for all new domain tables and models.
- Keep every tenant-scoped record linked to `workspace_id`.
- Do not add a repository layer by default.
- Prefer small action or service classes only when complexity justifies them.
- Keep code PostgreSQL-safe even if tests run on SQLite.
- Do not let records leak across workspaces in queries or policies.
- Use Pest for all tests.
- Never refresh or drop the main `.env` database during tests.
- Use a separate SQLite database for tests.
- Follow existing project patterns before introducing a new one.
- Prefer component-first Blade and Livewire-first interactions where needed.
- Use Tailwind classes consistently and extract repeated stacks when they repeat.

## Workspace Defaults

- Workspace slug is globally unique.
- `workspaces.owner_id` stays on the workspace table.
- `workspace_members` also includes an explicit `owner` role.
- Billing-ready workspace fields are present from the start.
- Test login user is seeded automatically by `DatabaseSeeder` through `TestUserSeeder`.

## Common Commands

```bash
php artisan migrate:fresh --seed
php artisan test --compact
php artisan test --compact tests/Feature/WorkspaceTenancyTest.php
php artisan test --compact tests/Feature/WorkspaceDomainSchemaTest.php
vendor/bin/pint --dirty --format agent
```

## Testing Notes

- Use focused feature tests for schema and tenant behavior.
- Assert workspace isolation explicitly.
- Refresh models in tests before checking database defaults.
- Prefer `assertModelExists()` and explicit relationship assertions.

## Implementation Notes

- The seeded login user is `test@example.com` with password `password`.
- Fresh database rebuilds should still leave that login available.
- Migration order matters because invoices reference subscriptions and workspace-scoped foreign keys depend on earlier tables.
- The workspace foundation is the base for future client, billing, and task features.

## Agent Workflow

- Read the current files before editing because the workspace may already contain user or formatter changes.
- Use Laravel Boost documentation before changing framework behavior.
- Keep changes minimal, validated, and aligned with the existing UUID and tenant rules.
- After editing PHP files, run Pint and the smallest useful test set.
- After schema changes, run `php artisan migrate:fresh --seed` when feasible.

## Docs Map

Use this README as the single source of truth. Read it first, then open a topic file only when you need implementation detail.

- [docs/agent-workflow.md](docs/agent-workflow.md) for agent behavior, tool order, and validation rules.
- [docs/architecture.md](docs/architecture.md) for layering, boundaries, and tenant-safe backend structure.
- [docs/domain-model.md](docs/domain-model.md) for workspaces, clients, projects, tasks, billing, and tenancy relationships.
- [docs/database.md](docs/database.md) for UUID schema rules, foreign keys, indexes, and migration order.
- [docs/er-diagram.md](docs/er-diagram.md) for the current entity relationship diagram.
- [docs/dataflow.md](docs/dataflow.md) for request lifecycle and domain dataflow references.
- [docs/policies.md](docs/policies.md) for role permissions and authorization enforcement by entity.
- [docs/testing.md](docs/testing.md) for Pest rules, SQLite test setup, and freshness checks.
- [docs/ui-and-styling.md](docs/ui-and-styling.md) for Blade, Livewire, Tailwind, and layout conventions.
- [docs/roadmap.md](docs/roadmap.md) for the phased implementation plan.
