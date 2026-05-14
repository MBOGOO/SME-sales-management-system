<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'is_active',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }

    // ── Role helpers ───────────────────────────────────────────
    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'A']);
    }

    public function isManager(): bool
    {
        return in_array($this->role, ['admin', 'manager', 'M']);
    }

    public function isCashier(): bool
    {
        return in_array($this->role, ['cashier', 'C']);
    }

    public function isInventoryStaff(): bool
    {
        return in_array($this->role, ['admin', 'manager', 'inventory_staff', 'I']);
    }

    public function hasRole(string|array $roles): bool
    {
        if (is_array($roles)) {
            return in_array($this->role, $roles);
        }

        return $this->role === $roles;
    }

    /** Check if this user's role has a given permission slug. Admin always returns true. */
    public function hasPermission(string $slug): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        return RolePermission::roleHas($this->role, $slug);
    }

    /** Override Gate::can() so @can('slug') works in Blade automatically */
    public function can($abilities, $arguments = []): bool
    {
        if (is_string($abilities) && ! class_exists($abilities)) {
            return $this->hasPermission($abilities);
        }

        return parent::can($abilities, $arguments);
    }

    public function permissions(): array
    {
        if ($this->isAdmin()) {
            return Permission::pluck('slug')->toArray();
        }

        return RolePermission::getPermissionsForRole($this->role);
    }
}
