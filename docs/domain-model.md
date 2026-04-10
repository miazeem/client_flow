# Domain Model

ClientFlow is a multi-tenant SaaS for freelancing agencies.

## Core Entities

- `users` is the auth anchor.
- `workspaces` owns the tenant boundary.
- `workspace_members` stores membership, role, and invite state.
- `workspace_invitations` stores invite tokens and acceptance metadata.
- `clients` belong to a workspace.
- `projects` belong to a workspace and client.
- `tasks` belong to a workspace and project.
- `time_entries` belong to a workspace, project, task, and user.
- `subscriptions` belong to a workspace and client.
- `invoices` belong to a workspace, client, optional project, and optional subscription.
- `invoice_items` belong to a workspace and invoice.

## Tenant Rules

- Every tenant-scoped record must include `workspace_id`.
- Workspace slug is globally unique.
- Workspaces keep `owner_id` and membership also includes `owner` role.
- Queries and policies must prevent cross-workspace access.

## Phase Notes

- Phase 1: workspace, membership, invitations.
- Phase 2: clients, projects, tasks, time entries, subscriptions, invoices, invoice items.
- Phase 3: policies, current-workspace resolver, and UI flows.

## Relationship Summary

- Workspace has many members, invitations, clients, and subscriptions.
- Client has many projects, invoices, and subscriptions.
- Project has many tasks and invoices.
- Task has many time entries.
- Invoice has many invoice items.
- Subscription may be referenced by invoices for recurring billing.
