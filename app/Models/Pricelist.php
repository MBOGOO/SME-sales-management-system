<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pricelist extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'discount',
        'description',
        'customer_group_id',
        'is_active',
        'valid_from',
        'valid_to',
        'priority',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'priority' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function customerGroup()
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    public function items()
    {
        return $this->hasMany(PricelistItem::class);
    }

    // ── Check if currently active ──────────────────────────────
    public function isCurrentlyActive(): bool
    {
        if (! $this->is_active) {
            return false;
        }
        if ($this->valid_from && $this->valid_from->isFuture()) {
            return false;
        }
        if ($this->valid_to && $this->valid_to->isPast()) {
            return false;
        }

        return true;
    }

    public function getStatusBadgeAttribute(): string
    {
        if (! $this->is_active) {
            return '<span class="badge bg-secondary">Inactive</span>';
        }
        if (! $this->isCurrentlyActive()) {
            return '<span class="badge bg-warning text-dark">Scheduled</span>';
        }

        return '<span class="badge bg-success">Active</span>';
    }
}
