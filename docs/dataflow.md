# Dataflow

This file describes request and data movement through ClientFlow in a tenant-safe way.

## High-Level Runtime Flow

```mermaid
flowchart TD
    U[User] --> A[Auth Guard]
    A --> MW[Workspace Context Middleware]
    MW --> C[Controller or Livewire Component]
    C --> P[Policy Check]
    P --> Q[Tenant-scoped Query\nworkspace_id enforced]
    Q --> M[Eloquent Models]
    M --> DB[(PostgreSQL)]
    DB --> M
    M --> C
    C --> R[Response or View]
```

## Workspace Invitation Flow

```mermaid
sequenceDiagram
    actor Owner as Workspace Owner/Admin
    participant UI as Web UI
    participant App as Laravel App
    participant DB as Database
    participant Mail as Mailer
    actor Invitee as Invitee

    Owner->>UI: Submit invite email + role
    UI->>App: POST invite
    App->>DB: Create workspace_invitation(token, expires_at)
    App->>Mail: Send invitation link
    Mail-->>Invitee: Invite email

    Invitee->>UI: Open invite link
    UI->>App: GET accept-invite token
    App->>DB: Validate token + expiry
    App->>DB: Create workspace_member
    App->>DB: Set accepted_at and accepted_by
    App-->>UI: Redirect to workspace dashboard
```

## Project to Invoice Dataflow

```mermaid
flowchart LR
    C[Client] --> P[Project]
    P --> T[Task]
    T --> TE[Time Entry]
    C --> S[Subscription]
    P --> I[Invoice]
    S --> I
    I --> II[Invoice Item]
    TE --> II
    T --> II
```

## Tenant Isolation Checkpoints

- Workspace context must be resolved before domain query execution.
- Policies should deny access when record workspace differs from current workspace.
- Mutations must validate chained ownership consistency:
  - `task.project.workspace_id == task.workspace_id`
  - `time_entry.task.workspace_id == time_entry.workspace_id`
  - `invoice.client.workspace_id == invoice.workspace_id`
- Cross-workspace reads and writes must fail even for authenticated users.

## Testing Dataflow Expectations

- Feature tests should assert both success and deny paths.
- Cross-workspace attempts must return authorization failure.
- `migrate:fresh --seed` should leave the test login user available.
