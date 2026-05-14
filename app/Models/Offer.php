<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Offer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'image', 'offer_type',
        'customer_group_id', 'discount_value', 'min_spend',
        'buy_quantity', 'free_quantity', 'free_product_id',
        'bundle_price', 'valid_from', 'valid_to',
        'usage_limit', 'usage_count', 'is_active', 'created_by',
    ];

    protected $casts = [
        'discount_value' => 'decimal:2',
        'min_spend' => 'decimal:2',
        'bundle_price' => 'decimal:2',
        'valid_from' => 'date',
        'valid_to' => 'date',
        'is_active' => 'boolean',
        'buy_quantity' => 'integer',
        'free_quantity' => 'integer',
        'usage_limit' => 'integer',
        'usage_count' => 'integer',
    ];

    // ── Offer type labels ──────────────────────────────────────
    public const TYPE_LABELS = [
        'percentage_off' => '% Off Products',
        'fixed_off' => 'Fixed Amount Off',
        'buy_x_get_y' => 'Buy X Get Y Free',
        'foc' => 'Free of Charge (FOC)',
        'bundle' => 'Bundle Deal',
        'spend_get_discount' => 'Spend & Save',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function customerGroup()
    {
        return $this->belongsTo(CustomerGroup::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'offer_products');
    }

    public function freeProduct()
    {
        return $this->belongsTo(Product::class, 'free_product_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function focRecords()
    {
        return $this->hasMany(FocRecord::class);
    }

    // ── Scope: active right now ────────────────────────────────
    public function scopeActive($query)
    {
        return $query->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('valid_from')->orWhere('valid_from', '<=', now()))
            ->where(fn ($q) => $q->whereNull('valid_to')->orWhere('valid_to', '>=', now()))
            ->where(fn ($q) => $q->whereNull('usage_limit')->orWhereColumn('usage_count', '<', 'usage_limit'));
    }

    // ── Check if offer applies to cart ────────────────────────
    /**
     * Apply this offer to a cart and return modifications.
     * Returns: ['discount' => float, 'foc_items' => [product_id => qty], 'message' => string]
     */
    public function applyToCart(array $cart, ?int $customerGroupId = null): array
    {
        if (! $this->isApplicable($cart, $customerGroupId)) {
            return ['discount' => 0, 'foc_items' => [], 'message' => ''];
        }

        $cartTotal = array_sum(array_column($cart, 'total'));
        $productIds = array_column($cart, 'product_id');
        $offerProdIds = $this->products()->pluck('products.id')->toArray();

        switch ($this->offer_type) {

            case 'percentage_off':
                $discount = 0;
                foreach ($cart as $item) {
                    if (empty($offerProdIds) || in_array($item['product_id'], $offerProdIds)) {
                        $discount += round($item['total'] * ($this->discount_value / 100), 2);
                    }
                }

                return ['discount' => $discount, 'foc_items' => [],
                    'message' => $this->discount_value.'% off applied'];

            case 'fixed_off':
                $discount = min($this->discount_value, $cartTotal);

                return ['discount' => $discount, 'foc_items' => [],
                    'message' => 'KES '.number_format($discount, 2).' off applied'];

            case 'buy_x_get_y':
                $focItems = [];
                $totalQtyInOffer = 0;
                foreach ($cart as $item) {
                    if (in_array($item['product_id'], $offerProdIds)) {
                        $totalQtyInOffer += $item['quantity'];
                    }
                }
                $sets = (int) floor($totalQtyInOffer / ($this->buy_quantity + $this->free_quantity));
                if ($sets > 0 && $this->free_product_id) {
                    $focItems[$this->free_product_id] = $sets * $this->free_quantity;
                }

                return ['discount' => 0, 'foc_items' => $focItems,
                    'message' => "Buy {$this->buy_quantity} Get {$this->free_quantity} Free"];

            case 'foc':
                $focItems = [];
                if ($this->free_product_id && $this->free_quantity > 0) {
                    $focItems[$this->free_product_id] = $this->free_quantity;
                }

                return ['discount' => 0, 'foc_items' => $focItems,
                    'message' => 'Free of Charge item(s) added'];

            case 'spend_get_discount':
                if ($cartTotal >= $this->min_spend) {
                    $discount = round($cartTotal * ($this->discount_value / 100), 2);

                    return ['discount' => $discount, 'foc_items' => [],
                        'message' => 'Spend KES '.number_format($this->min_spend, 0)." — {$this->discount_value}% off applied"];
                }

                return ['discount' => 0, 'foc_items' => [],
                    'message' => 'Spend KES '.number_format($this->min_spend - $cartTotal, 2).' more to unlock'];

            default:
                return ['discount' => 0, 'foc_items' => [], 'message' => ''];
        }
    }

    public function isApplicable(array $cart, ?int $customerGroupId = null): bool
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
        if ($this->usage_limit && $this->usage_count >= $this->usage_limit) {
            return false;
        }
        if ($this->customer_group_id && $this->customer_group_id !== $customerGroupId) {
            return false;
        }

        return true;
    }

    public function getTypeLabelAttribute(): string
    {
        return self::TYPE_LABELS[$this->offer_type] ?? $this->offer_type;
    }

    public function getStatusBadgeAttribute(): string
    {
        if (! $this->is_active) {
            return '<span class="badge bg-secondary">Inactive</span>';
        }
        if ($this->valid_from && $this->valid_from->isFuture()) {
            return '<span class="badge bg-info">Upcoming</span>';
        }
        if ($this->valid_to && $this->valid_to->isPast()) {
            return '<span class="badge bg-danger">Expired</span>';
        }

        return '<span class="badge bg-success">Active</span>';
    }
}
