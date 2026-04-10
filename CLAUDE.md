# ClientFlow AI Agent Rules

This file defines non-negotiable implementation rules for ClientFlow, a multi-tenant SaaS for freelancing agencies (workspaces, invited users, clients, projects, tasks, and billing).

## Product Context

- Product name: ClientFlow.
- Domain: Multi-tenant workspace SaaS.
- Core roles in a workspace: staff, clients, and invited users.
- Current feature scope: workspaces, projects, tasks, invitation flow, client billing (one-off and subscription).

## Core Stack Rules

- Backend framework: Laravel 13 patterns only.
- UI stack: Livewire-first approach where interactive behavior is needed.
- UI components: Flux UI components are allowed with Livewire.
- Starter patterns: follow latest Laravel Breeze component conventions.
- Documentation and implementation guidance must use Laravel Boost tools first.

## Database Rules (Strict)

- UUID-only IDs: all primary keys must be UUIDs.
- No auto-increment IDs for domain models.
- Foreign keys must also be UUID-based and type-compatible with referenced keys.
- Follow the UUID reference implementation pattern used by the existing User model and users migration.
- New migrations and models must preserve UUID consistency across relationships.
- Production target database is PostgreSQL; schema design and Eloquent queries must be PostgreSQL-compatible.

## Multi-Tenancy Rules

- Every tenant-scoped entity must include clear workspace ownership.
- Tenant data boundaries must be enforced in query logic and authorization.
- Never leak records across workspaces.
- Invite and membership flows must always resolve against the correct workspace context.

## Testing Rules (Strict)

- Test framework: PestPHP only.
- Never refresh or drop the main database configured in .env for test runs.
- Use a separate SQLite database for tests.
- Tests may reset/refresh only the test database.
- Even when testing on SQLite, code and queries must remain PostgreSQL-safe.

## Frontend and Design Rules

- Tailwind rule: strictly follow Tailwind CSS v4-style configuration and patterns for new UI work.
- Use design tokens for colors, spacing, typography, radius, shadows, and states.
- Keep a dedicated design tokens source file and reference tokens instead of hardcoded values.
- Do not introduce duplicate utility compositions if an equivalent pattern already exists.
- When utility stacks become repetitive, extract reusable semantic classes using @apply.
- If identical class patterns already repeat across components, consolidate into reusable classes and replace duplicates.
- Dashboard UI direction should follow modern, clean, shadcn-inspired UX patterns.

## Blade and Component Rules

- Prefer modern component-first Blade usage.
- Use latest Breeze-style components like <x-card /> where applicable.
- Prefer layout components with {{ $slot }}.
- Do not use legacy @extends/@yield patterns for new UI unless explicitly required by existing code.

## Architecture Rules

- Apply SOLID principles in all new backend code.
- Prefer clear action/service classes only when complexity justifies extraction.
- Do not introduce a repository layer by default.
- Reuse existing abstractions before creating new ones.

## Agent Workflow Rules

- Before changing Laravel behavior, search Laravel Boost docs first.
- Prefer existing project patterns over inventing new structures.
- For generated code, ensure naming is explicit and domain-driven.
- Keep code changes minimal, test-backed, and consistent with this ruleset.

## Implementation Checklist for AI Agents

- Does every new table/model use UUID primary keys?
- Are all relationships UUID-compatible?
- Is tenant isolation enforced for workspace-scoped queries?
- Are tests written in Pest and pointed at the test SQLite database only?
- Is implementation PostgreSQL-compatible?
- Are Tailwind styles tokenized and reusable?
- Did you avoid duplicating existing classes/components?
- Did you use Laravel Boost docs before implementation?
- Are Blade/layout patterns component-first with slots?
