# ER Diagram

This ER diagram represents the current ClientFlow multi-tenant schema.

## Notes

- All domain primary keys are UUID.
- Every tenant-scoped table includes `workspace_id`.
- `invoices` can optionally reference `projects` and `subscriptions`.

## MVP-Only ER Diagram

This view is intentionally small for planning and quick onboarding.

```mermaid
erDiagram
    USERS ||--o{ WORKSPACES : owns
    USERS ||--o{ WORKSPACE_MEMBERS : joins
    USERS ||--o{ WORKSPACE_INVITATIONS : sends

    WORKSPACES ||--o{ WORKSPACE_MEMBERS : has
    WORKSPACES ||--o{ WORKSPACE_INVITATIONS : has
    WORKSPACES ||--o{ CLIENTS : has
    WORKSPACES ||--o{ PROJECTS : has
    WORKSPACES ||--o{ TASKS : has
    WORKSPACES ||--o{ INVOICES : has

    CLIENTS ||--o{ PROJECTS : has
    CLIENTS ||--o{ INVOICES : billed_on

    PROJECTS ||--o{ TASKS : has
    PROJECTS ||--o{ INVOICES : billed_on

    INVOICES ||--o{ INVOICE_ITEMS : contains

    USERS {
      uuid id PK
      string email
    }

    WORKSPACES {
      uuid id PK
      uuid owner_id FK
      string slug UNIQUE
      string status
    }

    WORKSPACE_MEMBERS {
      uuid id PK
      uuid workspace_id FK
      uuid user_id FK
      string role
    }

    WORKSPACE_INVITATIONS {
      uuid id PK
      uuid workspace_id FK
      uuid invited_by FK
      string email
      string token UNIQUE
      datetime expires_at
    }

    CLIENTS {
      uuid id PK
      uuid workspace_id FK
      string slug
      string status
    }

    PROJECTS {
      uuid id PK
      uuid workspace_id FK
      uuid client_id FK
      string slug
      string status
    }

    TASKS {
      uuid id PK
      uuid workspace_id FK
      uuid project_id FK
      string status
    }

    INVOICES {
      uuid id PK
      uuid workspace_id FK
      uuid client_id FK
      uuid project_id FK
      string number
      string status
      date issue_date
      decimal total
    }

    INVOICE_ITEMS {
      uuid id PK
      uuid workspace_id FK
      uuid invoice_id FK
      decimal quantity
      decimal total
    }
```

## Full ER Diagram

```mermaid
erDiagram
    USERS ||--o{ WORKSPACES : owns
    USERS ||--o{ WORKSPACE_MEMBERS : joins
    USERS ||--o{ WORKSPACE_INVITATIONS : sends
    USERS ||--o{ WORKSPACE_INVITATIONS : accepts

    WORKSPACES ||--o{ WORKSPACE_MEMBERS : has
    WORKSPACES ||--o{ WORKSPACE_INVITATIONS : has
    WORKSPACES ||--o{ CLIENTS : has
    WORKSPACES ||--o{ PROJECTS : has
    WORKSPACES ||--o{ TASKS : has
    WORKSPACES ||--o{ TIME_ENTRIES : has
    WORKSPACES ||--o{ SUBSCRIPTIONS : has
    WORKSPACES ||--o{ INVOICES : has
    WORKSPACES ||--o{ INVOICE_ITEMS : has

    CLIENTS ||--o{ PROJECTS : has
    CLIENTS ||--o{ SUBSCRIPTIONS : has
    CLIENTS ||--o{ INVOICES : billed_on

    PROJECTS ||--o{ TASKS : has
    PROJECTS ||--o{ TIME_ENTRIES : logs
    PROJECTS ||--o{ INVOICES : billed_on
    PROJECTS ||--o{ INVOICE_ITEMS : source

    TASKS ||--o{ TIME_ENTRIES : logs
    TASKS ||--o{ INVOICE_ITEMS : source

    TIME_ENTRIES ||--o{ INVOICE_ITEMS : source

    SUBSCRIPTIONS ||--o{ INVOICES : generates

    INVOICES ||--o{ INVOICE_ITEMS : contains

    USERS {
      uuid id PK
      string name
      string email
    }

    WORKSPACES {
      uuid id PK
      uuid owner_id FK
      string name
      string slug UNIQUE
      string status
      string plan
    }

    WORKSPACE_MEMBERS {
      uuid id PK
      uuid workspace_id FK
      uuid user_id FK
      string role
      string status
    }

    WORKSPACE_INVITATIONS {
      uuid id PK
      uuid workspace_id FK
      uuid invited_by FK
      uuid accepted_by FK
      string email
      string token UNIQUE
      string role
      datetime expires_at
      datetime accepted_at
    }

    CLIENTS {
      uuid id PK
      uuid workspace_id FK
      uuid owner_id FK
      string name
      string slug
      string status
    }

    PROJECTS {
      uuid id PK
      uuid workspace_id FK
      uuid client_id FK
      uuid owner_id FK
      string name
      string slug
      string status
    }

    TASKS {
      uuid id PK
      uuid workspace_id FK
      uuid project_id FK
      uuid assignee_id FK
      string title
      string status
      string priority
    }

    TIME_ENTRIES {
      uuid id PK
      uuid workspace_id FK
      uuid project_id FK
      uuid task_id FK
      uuid user_id FK
      int minutes
      bool billable
      datetime started_at
      datetime ended_at
    }

    SUBSCRIPTIONS {
      uuid id PK
      uuid workspace_id FK
      uuid client_id FK
      string name
      string status
      string billing_interval
      decimal amount
      date starts_at
    }

    INVOICES {
      uuid id PK
      uuid workspace_id FK
      uuid client_id FK
      uuid project_id FK
      uuid subscription_id FK
      string number
      string status
      date issue_date
      date due_date
      decimal total
    }

    INVOICE_ITEMS {
      uuid id PK
      uuid workspace_id FK
      uuid invoice_id FK
      uuid project_id FK
      uuid task_id FK
      uuid time_entry_id FK
      string description
      decimal quantity
      decimal unit_price
      decimal total
    }
```
