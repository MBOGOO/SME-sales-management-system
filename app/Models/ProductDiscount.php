<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductDiscount extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id', 'name', 'discount_type',
        'discount_value', 'valid_from', 'valid_to',
        'is_active', 'created_by',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'is_active' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ── Scope: currently active ────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_from')->orWhere('valid_from', '<=', now()))
            ->where(fn ($q) => $q->whereNull('valid_to')->orWhere('valid_to', '>=', now()));
    }

    // ── Compute discounted price ───────────────────────────────
    public function applyTo(float $price): float
    {
        return match ($this->discount_type) {
            'percentage' => round($price * (1 - $this->discount_value / 100), 2),
            'fixed' => max(0, round($price - $this->discount_value, 2)),
            default => $price,
        };
    }

    public function getLabelAttribute(): string
    {
        return $this->discount_type === 'percentage'
            ? $this->discount_value.'% off'
            : 'KES '.number_format($this->discount_value, 2).' off';
    }

    public function getIsCurrentlyActiveAttribute(): bool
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
}
