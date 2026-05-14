<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'phone', 'address',
        'city', 'credit_limit', 'current_balance', 'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function getTotalPurchasesAttribute(): float
    {
        return $this->sales()->where('status', 'completed')->sum('total_amount');
    }

    public function hasCredit(): bool
    {
        return $this->current_balance > 0;
    }

    public function canPurchaseOnCredit(float $amount): bool
    {
        return ($this->current_balance + $amount) <= $this->credit_limit;
    }
}
