# Policies and Authorization

This file defines authorization direction for tenant-safe behavior.

## Core Goal

Prevent cross-workspace data access while supporting role-based behavior.

## Role Model

Workspace roles:
- `owner`
- `admin`
- `staff`
- `client`

## Baseline Rules

- Users can access only entities in workspaces where they are active members.
- `owner` has full workspace control including billing and membership management.
- `admin` can manage members (except owner transfer), projects, tasks, and client records.
- `staff` can work on assigned and visible project/task records.
- `client` has restricted visibility to approved client-facing records.

## Policy Targets

Create policies for:
- Workspace
- WorkspaceMember
- WorkspaceInvitation
- Client
- Project
- Task
- TimeEntry
- Subscription
- Invoice
- InvoiceItem

## Common Checks

- Is the user an active member of the workspace?
- Is the record workspace equal to the current workspace context?
- Is the user role sufficient for the action?
- Is ownership required for this action?

## Sensitive Actions

Only owner should:
- transfer workspace ownership
- archive or delete workspace
- manage billing-critical settings

Owner and admin can usually:
- invite or remove members
- create and manage clients, projects, and tasks

## Testing Requirements

- Add feature tests for allow and deny cases per role.
- Add cross-workspace denial tests for each policy target.
- Add invitation token and expiry authorization tests.
- Validate policy behavior in both controller and Livewire entry points.

## Implementation Notes

- Keep policy methods small and explicit.
- Reuse membership and role checks through helper methods or dedicated services when repeated.
- Do not rely on UI-level restrictions alone; backend policy checks are mandatory.
