<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use App\Models\Permission;

class PermissionService
{
    /**
     * Get permissions for authenticated user (cached)
     */
    public static function forUser($user): array
    {
        if (!$user || !$user->role) {
            return [];
        }

        return Cache::remember(
            self::cacheKey($user),
            now()->addHours(5),
            fn () => self::resolvePermissions($user)
        );
    }

    /**
     * Resolve permissions from DB
     */
    private static function resolvePermissions($user): array
    {
        // Power level 1 = super admin → ALL permissions
        if ((int) $user->role->power_level === 1) {
            return Permission::select('module', 'action')
                ->get()
                ->groupBy('module')
                ->map(fn ($items) => $items->pluck('action')->values())
                ->toArray();
        }

        // Normal roles
        return $user->role
        ->permissions()
        ->distinct()
        ->select('permissions.module', 'permissions.action')
        ->get()
        ->groupBy('module')
        ->map(fn ($items) => $items->pluck('action')->unique()->values())
        ->toArray();
    }

    /**
     * Clear permission cache for a user
     */
    public static function forget($user): void
    {
        Cache::forget(self::cacheKey($user));
    }

    /**
     * Clear all permission cache (optional helper)
     */
    public static function forgetAll(): void
    {
        Cache::flush();
    }

    private static function cacheKey($user): string
    {
        return "permissions_user_{$user->id}";
    }
}
