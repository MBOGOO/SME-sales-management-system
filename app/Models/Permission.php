<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'module', 'description', 'sort_order',
    ];

    // ── Relationships ──────────────────────────────────────────
    public function rolePermissions()
    {
        return $this->hasMany(RolePermission::class);
    }

    // ── Scopes ─────────────────────────────────────────────────
    public function scopeForModule($query, string $module)
    {
        return $query->where('module', $module);
    }

    // ── Get all permissions grouped by module ──────────────────
    public static function groupedByModule(): Collection
    {
        return self::orderBy('module')->orderBy('sort_order')->get()
            ->groupBy('module');
    }
}
