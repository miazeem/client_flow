<?php

use App\Models\Client;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Project;
use App\Models\Subscription;
use App\Models\Task;
use App\Models\TimeEntry;
use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceMember;

test('workspace domain records can be created and related', function () {
    $owner = User::factory()->create();
    $workspace = Workspace::query()->create([
        'owner_id' => $owner->id,
        'name' => 'Agency Workspace',
        'slug' => 'agency-workspace',
    ]);

    WorkspaceMember::query()->create([
        'workspace_id' => $workspace->id,
        'user_id' => $owner->id,
        'role' => 'owner',
        'status' => 'active',
        'joined_at' => now(),
    ]);

    $client = Client::query()->create([
        'workspace_id' => $workspace->id,
        'owner_id' => $owner->id,
        'name' => 'Acme Client',
        'slug' => 'acme-client',
        'status' => 'active',
    ]);

    $project = Project::query()->create([
        'workspace_id' => $workspace->id,
        'client_id' => $client->id,
        'owner_id' => $owner->id,
        'name' => 'Website Redesign',
        'slug' => 'website-redesign',
        'status' => 'active',
    ]);

    $task = Task::query()->create([
        'workspace_id' => $workspace->id,
        'project_id' => $project->id,
        'assignee_id' => $owner->id,
        'created_by' => $owner->id,
        'title' => 'Design homepage',
        'status' => 'todo',
    ]);

    $timeEntry = TimeEntry::query()->create([
        'workspace_id' => $workspace->id,
        'project_id' => $project->id,
        'task_id' => $task->id,
        'user_id' => $owner->id,
        'started_at' => now()->subHour(),
        'ended_at' => now(),
        'minutes' => 60,
        'billable' => true,
    ]);

    $subscription = Subscription::query()->create([
        'workspace_id' => $workspace->id,
        'client_id' => $client->id,
        'name' => 'Monthly Retainer',
        'status' => 'active',
        'starts_at' => now()->toDateString(),
        'amount' => 2500,
    ]);

    $invoice = Invoice::query()->create([
        'workspace_id' => $workspace->id,
        'client_id' => $client->id,
        'project_id' => $project->id,
        'subscription_id' => $subscription->id,
        'number' => 'INV-1001',
        'issue_date' => now()->toDateString(),
        'status' => 'draft',
    ]);

    $invoiceItem = InvoiceItem::query()->create([
        'workspace_id' => $workspace->id,
        'invoice_id' => $invoice->id,
        'project_id' => $project->id,
        'task_id' => $task->id,
        'time_entry_id' => $timeEntry->id,
        'description' => 'Design homepage work',
        'quantity' => 1,
        'unit_price' => 250,
        'total' => 250,
        'sort_order' => 1,
    ]);

    expect($client->workspace->is($workspace))->toBeTrue()
        ->and($project->client->is($client))->toBeTrue()
        ->and($task->project->is($project))->toBeTrue()
        ->and($timeEntry->task->is($task))->toBeTrue()
        ->and($invoice->client->is($client))->toBeTrue()
        ->and($invoiceItem->invoice->is($invoice))->toBeTrue()
        ->and($subscription->client->is($client))->toBeTrue();
});
