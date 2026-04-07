<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use App\Models\Permission;
use App\Models\RolePermission;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class GeneratePermissions extends Command
{
    protected $signature = 'permissions:generate';
    protected $description = 'Sync permissions with routes (create + cleanup)';

    public function handle()
    {
        $this->info('Scanning routes...');
        $routes = Route::getRoutes();

        $routePermissions = [];

        foreach ($routes as $route) {
            $name = $route->getName();

            if (!$name || !str_contains($name, '.')) {
                continue;
            }

            [$module, $action] = explode('.', $name, 2);

            // Skip internal/system routes
            if (in_array($module, ['sanctum', 'ignition', 'telescope'])) {
                continue;
            }

            $key = "{$module}.{$action}";
            $routePermissions[$key] = compact('module', 'action');
        }


        $this->info('Syncing permissions...');
        foreach ($routePermissions as $perm) {
            Permission::firstOrCreate($perm);
        }


        $dbPermissions = Permission::all();
        $obsoletePermissions = $dbPermissions->filter(function ($perm) use ($routePermissions) {
            $key = "{$perm->module}.{$perm->action}";
            return !isset($routePermissions[$key]);
        });

        if ($obsoletePermissions->isEmpty()) {
            $this->info('No obsolete permissions found.');
        } else {
            $this->warn('Removing obsolete permissions...');

            foreach ($obsoletePermissions as $permission) {
                $this->line("Removing: {$permission->module}.{$permission->action}");

                RolePermission::where('permission_id', $permission->id)->delete();

                $permission->delete();
            }
        }

        Cache::flush();

        $this->info('Permission sync completed successfully.');
    }
}
