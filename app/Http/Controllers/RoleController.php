<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Inertia\Inertia;
use Inertia\Response;

class RoleController extends Controller
{
    public function index(Request $request): Response
    {
        $roles = Role::all();
        return Inertia::render('Settings/Roles/Roles',
            [
                'roles' => $roles
            ]
        );
    }

    public function create(Request $request): Response
    {
        $permissions  = Permission::all();

        $nextPowerLevel = Role::max('power_level') + 1;

        return Inertia::render('Settings/Roles/AddRoles', [
            'permissions' => $permissions,
            'nextPowerLevel' => $nextPowerLevel,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'         => 'required|string|max:100|unique:roles,name',
            'power_level'  => 'required|integer|min:1|unique:roles,power_level',
            'permissions'  => 'required|array',
        ]);

        // Create Role
        $role = Role::create([
            'name'        => $request->name,
            'power_level' => $request->power_level,
            'description' => $request->description ?? null,
        ]);

        // Flatten selected permissions
        $selectedPermissionIds = [];

        foreach ($request->permissions as $moduleData) {
            foreach ($moduleData['permissions'] as $action) {

                $permission = Permission::where('module', strtolower($moduleData['page']))
                    ->where('action', $action)
                    ->first();

                if ($permission) {
                    $selectedPermissionIds[] = $permission->id;
                }
            }
        }

        // Attach permissions
        $role->permissions()->sync($selectedPermissionIds);
        Cache::flush();

        return redirect()->route('roles.list')
            ->with('success', 'Role created successfully!');
    }

    public function edit(Role $role){
        $modules = Permission::select('module')
            ->distinct()
            ->orderBy('module')
            ->pluck('module');

        $allPermissions = Permission::all();

        $assignedPermissions = $role->permissions()->pluck('permissions.id')->toArray();
        Cache::flush();

        return inertia('Settings/Roles/EditRole', [
            'role' => $role,
            'modules' => $modules,
            'allPermissions' => $allPermissions,
            'assignedPermissions' => $assignedPermissions
        ]);
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:roles,name,' . $role->id,
            'permissions' => 'required|array'
        ]);

        // Update role name
        $role->update([
            'name' => $request->name,
        ]);

        $selectedPermissionIds = [];

        foreach ($request->permissions as $moduleData) {
            foreach ($moduleData['permissions'] as $action) {
                $permission = Permission::where('module', strtolower($moduleData['page']))
                    ->where('action', $action)
                    ->first();

                if ($permission) {
                    $selectedPermissionIds[] = $permission->id;
                }
            }
        }

        // Sync permissions
        $role->permissions()->sync($selectedPermissionIds);
        Cache::flush();

        return redirect()->route('roles.list')
            ->with('success', 'Role updated successfully!');
    }

    public function destroy($id): RedirectResponse
    {
        $role = Role::with(['users', 'permissions'])->findOrFail($id);

        if ($role->users && $role->users->count() > 0) {
            return redirect()
                ->back()
                ->with('error', "Role '{$role->name}' cannot be deleted because users are assigned to it.");
        }

        $role->permissions()->detach();

        $role->delete();
        Cache::flush();

        return redirect()
            ->back()
            ->with('success', "Role '{$role->name}' deleted successfully.");
    }

}
