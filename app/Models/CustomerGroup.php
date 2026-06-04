<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'code', 'description', 'color',
        'discount_type', 'discount_value',
        'default_credit_limit', 'allow_credit', 'is_default',
        'is_active', // Add this line
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'default_credit_limit' => 'decimal:2',
        'allow_credit' => 'boolean',
        'is_default' => 'boolean',
        'is_active' => 'boolean', // Add this line (optional but recommended)
    ];

    // ── Relationships ──────────────────────────────────────────
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function pricelists()
    {
        return $this->hasMany(Pricelist::class);
    }

    public function offers()
    {
        return $this->hasMany(Offer::class);
    }

    // ── Helpers ────────────────────────────────────────────────
    /**
     * Get the active pricelist for this group (highest priority, within date range).
     */
    public function getActivePricelist(): ?Pricelist
    {
        return $this->pricelists()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->orderByDesc('priority')
            ->first();
    }

    /**
     * Compute the selling price for a product considering this group's discount.
     */
    public function getPriceForProduct(Product $product): float
    {
        // 1. Check active pricelist
        $pricelist = $this->getActivePricelist();
        if ($pricelist) {
            $item = $pricelist->items()->where('product_id', $product->id)->first();
            if ($item) {
                return (float) $item->getComputedPrice($product);
            }
        }

        // 2. Fall back to group-level discount
        $base = (float) $product->selling_price;
        if ($this->discount_type === 'percentage') {
            return round($base * (1 - $this->discount_value / 100), 2);
        }
        if ($this->discount_type === 'fixed') {
            return max(0, round($base - $this->discount_value, 2));
        }

        // 3. No discount — return standard price
        return $base;
    }

    /**
     * Human-readable discount label.
     */
    public function getDiscountLabelAttribute(): string
    {
        return match ($this->discount_type) {
            'percentage' => $this->discount_value.'% off',
            'fixed' => 'KES '.number_format($this->discount_value, 2).' off',
            default => 'Standard Price',
        };
    }
}
