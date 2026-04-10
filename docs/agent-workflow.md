# Agent Workflow

This file is for AI agents and contributors who need the implementation rules in one place.

## Read Order

1. Read the root [README.md](../README.md) first.
2. Open only the topic file you need.
3. If the task is backend-heavy, read [architecture.md](architecture.md).
4. If the task changes authorization, read [policies.md](policies.md).
5. Prefer the smallest possible change set.

## Tool Order

- Use Laravel Boost docs before changing Laravel behavior.
- Read current files before editing if there may be user changes.
- Run Pint after editing PHP files.
- Run the smallest useful test set before expanding validation.
- Use `php artisan migrate:fresh --seed` when schema changes need full verification.

## Validation Rules

- Do not skip tests for backend changes.
- Keep work PostgreSQL-safe even when tests run on SQLite.
- Avoid introducing new patterns when the repository already has one.
- Preserve UUID consistency across all tenant tables.

## Safety Rules

- Never refresh the production database in `.env` during tests.
- Keep workspace-scoped data isolated.
- Do not make unrelated refactors while implementing a feature.
