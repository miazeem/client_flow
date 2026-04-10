# Architecture

This file explains how to structure backend code for ClientFlow.

## Principles

- Keep Laravel-first architecture.
- Follow SOLID principles where they improve clarity.
- Do not add a repository layer by default.
- Prefer direct Eloquent usage with clear scopes and relationships.
- Extract action or service classes only when complexity justifies it.

## Multi-Tenant Shape

- Tenant boundary is the workspace.
- Tenant entities must include `workspace_id`.
- Authorization and query filters must always enforce workspace context.
- Membership and invitation flows are part of the tenancy core.

## Recommended Layers

- Routes and middleware: resolve current workspace and verify membership.
- Controllers or Livewire components: orchestrate request-level behavior.
- Models: relationships, casts, and reusable query scopes.
- Policies: enforce role and ownership constraints.
- Actions or services: isolate complex workflows such as invitation acceptance, invoice finalization, and subscription renewal.

## Query and Authorization Pattern

- Always scope tenant queries by `workspace_id`.
- Validate relationship consistency for chained entities (project belongs to same workspace as task, invoice, and time entry).
- Use policies for mutation actions and sensitive reads.

## Data Lifecycle

- Prefer soft deletes for recoverability and auditability.
- Keep delete behavior explicit in foreign keys (`cascadeOnDelete`, `nullOnDelete`, `restrictOnDelete`).
- Preserve UUID key consistency across all tables.

## Suggested Next Architectural Work

- Add current workspace resolver middleware.
- Add policy coverage for all tenant entities.
- Add tenant-aware query scopes on domain models.
- Add invitation acceptance and workspace switch flows as dedicated actions.
