<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    public const VAT_RATE = 0.16;

    protected $fillable = [
        'category_id', 'supplier_id', 'name', 'sku', 'barcode',
        'description', 'buying_price', 'selling_price',
        'stock_quantity', 'low_stock_threshold', 'unit',
        'image', 'is_active',
    ];

    protected $casts = [
        'buying_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'low_stock_threshold' => 'integer',
        'is_active' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function saleItems()
    {
        return $this->hasMany(SaleItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    // ── VAT Helpers ───────────────────────────────────────────

    // Base price (without VAT)
    public function getBaseSellingPriceAttribute(): float
    {
        return round($this->selling_price / (1 + self::VAT_RATE), 2);
    }

    // VAT amount included
    public function getVatAmountAttribute(): float
    {
        return round($this->selling_price - $this->base_selling_price, 2);
    }

    // ── Stock helpers ──────────────────────────────────────────
    public function isLowStock(): bool
    {
        return $this->stock_quantity <= $this->low_stock_threshold;
    }

    public function isOutOfStock(): bool
    {
        return $this->stock_quantity <= 0;
    }

    // ── Profit ─────────────────────────────────────────────────
    public function getProfitMarginAttribute(): float
    {
        if ($this->buying_price == 0) {
            return 0;
        }

        return round((($this->selling_price - $this->buying_price) / $this->buying_price) * 100, 2);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image
            ? asset('storage/'.$this->image)
            : asset('images/no-product.png');
    }

    // ── Stock management ───────────────────────────────────────
    public function deductStock(int $qty, int $userId, ?string $reference = null, ?int $referenceId = null): void
    {
        $before = $this->stock_quantity;
        $this->decrement('stock_quantity', $qty);

        StockMovement::create([
            'product_id' => $this->id,
            'user_id' => $userId,
            'type' => 'sale',
            'quantity' => -$qty,
            'stock_before' => $before,
            'stock_after' => $before - $qty,
            'reference_type' => $reference,
            'reference_id' => $referenceId,
        ]);
    }

    public function addStock(int $qty, int $userId, string $type = 'purchase', ?string $notes = null): void
    {
        $before = $this->stock_quantity;
        $this->increment('stock_quantity', $qty);

        StockMovement::create([
            'product_id' => $this->id,
            'user_id' => $userId,
            'type' => $type,
            'quantity' => $qty,
            'stock_before' => $before,
            'stock_after' => $before + $qty,
            'notes' => $notes,
        ]);
    }
}
