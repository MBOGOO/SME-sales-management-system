<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricelistItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'pricelist_id', 'product_id', 'min_qty',
        'price_type', 'price_value', 'computed_price',
    ];

    protected $casts = [
        'price_value' => 'decimal:2',
        'computed_price' => 'decimal:2',
        'min_qty' => 'integer',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function pricelist()
    {
        return $this->belongsTo(Pricelist::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ── Compute effective price ────────────────────────────────
    public function getComputedPrice(?Product $product = null): float
    {
        $product ??= $this->product;

        return match ($this->price_type) {
            'fixed' => (float) $this->price_value,
            'percentage_off' => round(
                (float) $product->selling_price * (1 - $this->price_value / 100),
                2
            ),
            'percentage_on_cost' => round(
                (float) $product->buying_price * (1 + $this->price_value / 100),
                2
            ),
            default => (float) $product->selling_price,
        };
    }

    /**
     * Saving hook: always cache the computed price.
     */
    protected static function boot()
    {
        parent::boot();
        static::saving(function (self $item) {
            if ($item->product) {
                $item->computed_price = $item->getComputedPrice();
            }
        });
    }
}
