<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RolePermission extends Model
{
    use HasFactory;

    protected $fillable = ['role', 'permission_id'];

    // ── Relationships ──────────────────────────────────────────
    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }

    // ── Static helpers ─────────────────────────────────────────

    /**
     * Get all permission slugs for a given role.
     * Cached in memory per request.
     */
    public static function getPermissionsForRole(string $role): array
    {
        static $cache = [];

        if (! isset($cache[$role])) {
            $cache[$role] = self::where('role', $role)
                ->with('permission')
                ->get()
                ->pluck('permission.slug')
                ->toArray();
        }

        return $cache[$role];
    }

    /**
     * Sync permissions for a given role (replaces all existing).
     */
    public static function syncForRole(string $role, array $permissionIds): void
    {
        // Delete existing
        self::where('role', $role)->delete();

        // Insert new
        $records = array_map(fn ($id) => [
            'role' => $role,
            'permission_id' => $id,
            'created_at' => now(),
            'updated_at' => now(),
        ], $permissionIds);

        if (! empty($records)) {
            self::insert($records);
        }
    }

    /**
     * Check if a role has a specific permission slug.
     */
    public static function roleHas(string $role, string $permissionSlug): bool
    {
        return in_array($permissionSlug, self::getPermissionsForRole($role));
    }
}
