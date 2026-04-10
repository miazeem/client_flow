<?php

use App\Models\User;
use App\Models\Workspace;
use App\Models\WorkspaceInvitation;
use App\Models\WorkspaceMember;
use Illuminate\Database\QueryException;
use Illuminate\Support\Str;

test('workspace can be created with billing-ready defaults', function () {
    $owner = User::factory()->create();

    $workspace = Workspace::query()->create([
        'owner_id' => $owner->id,
        'name' => 'Acme Agency',
        'slug' => 'acme-agency',
        'billing_email' => 'billing@acme.test',
    ]);

    $this->assertModelExists($workspace);
    $workspace->refresh();

    expect($workspace->status)->toBe('active')
        ->and($workspace->plan)->toBe('free')
        ->and($workspace->is_trial)->toBeTrue()
        ->and($workspace->currency)->toBe('USD')
        ->and($workspace->timezone)->toBe('UTC');
});

test('workspace member is unique per workspace and user', function () {
    $owner = User::factory()->create();
    $member = User::factory()->create();

    $workspace = Workspace::query()->create([
        'owner_id' => $owner->id,
        'name' => 'Uniq Workspace',
        'slug' => 'uniq-workspace',
    ]);

    WorkspaceMember::query()->create([
        'workspace_id' => $workspace->id,
        'user_id' => $member->id,
        'role' => 'staff',
        'status' => 'active',
    ]);

    $this->expectException(QueryException::class);

    WorkspaceMember::query()->create([
        'workspace_id' => $workspace->id,
        'user_id' => $member->id,
        'role' => 'admin',
        'status' => 'active',
    ]);
});

test('workspace invitation stores token and role', function () {
    $owner = User::factory()->create();

    $workspace = Workspace::query()->create([
        'owner_id' => $owner->id,
        'name' => 'Invite Workspace',
        'slug' => 'invite-workspace',
    ]);

    $invitation = WorkspaceInvitation::query()->create([
        'workspace_id' => $workspace->id,
        'email' => 'new.staff@example.com',
        'invited_by' => $owner->id,
        'role' => 'staff',
        'token' => (string) Str::uuid(),
        'expires_at' => now()->addDays(30),
    ]);

    $this->assertModelExists($invitation);
    expect($invitation->accepted_at)->toBeNull()
        ->and($invitation->role)->toBe('staff');
});
