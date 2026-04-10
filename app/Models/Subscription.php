<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'workspace_id',
    'client_id',
    'name',
    'description',
    'status',
    'billing_interval',
    'interval_count',
    'amount',
    'currency',
    'starts_at',
    'trial_ends_at',
    'next_billing_at',
    'canceled_at',
    'ended_at',
    'auto_renew',
    'created_by',
    'updated_by',
])]
#[Table(keyType: 'string', incrementing: false)]
class Subscription extends Model
{
    use HasUuids, SoftDeletes;

    protected function casts(): array
    {
        return [
            'starts_at' => 'date',
            'trial_ends_at' => 'date',
            'next_billing_at' => 'date',
            'canceled_at' => 'datetime',
            'ended_at' => 'datetime',
            'interval_count' => 'integer',
            'amount' => 'decimal:2',
            'auto_renew' => 'boolean',
        ];
    }

    public function workspace(): BelongsTo
    {
        return $this->belongsTo(Workspace::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
