# Database Rules

Use this file when designing migrations, indexes, and relationships.

## Hard Rules

- UUID primary keys for all domain models.
- No auto-increment IDs for tenant tables.
- Foreign keys must be UUID-compatible with the referenced key.
- PostgreSQL is the production target.
- Keep migrations reversible unless the change is intentionally irreversible.

## Workspace Tables

- `workspaces`: ownership, slug, billing defaults, plan state, soft deletes.
- `workspace_members`: unique workspace-user pair, explicit roles, soft deletes.
- `workspace_invitations`: token-based invites with expiry and acceptance tracking.

## Future Tenant Tables

- Include `workspace_id` on every tenant-scoped table.
- Add `created_by` and `updated_by` where audit context matters.
- Use `softDeletes()` for records that may need restoration or audit history.
- Add composite indexes for common tenant filters such as `workspace_id` plus `status` or `created_at`.

## Migration Order

1. `workspaces`
2. `workspace_members`
3. `workspace_invitations`
4. `clients`
5. `projects`
6. `tasks`
7. `time_entries`
8. `subscriptions`
9. `invoices`
10. `invoice_items`

## Index Guidance

- Slugs that are workspace-local should use `unique(['workspace_id', 'slug'])`.
- Transaction and timeline tables should index `workspace_id` plus the most common sort column.
- Keep foreign key delete behavior explicit with `cascadeOnDelete`, `nullOnDelete`, or `restrictOnDelete`.

## Current Schema Status

- Workspace foundation is implemented.
- Client/billing/project domain tables are implemented.
- The test user seeder is wired through `DatabaseSeeder` for fresh database setup.
