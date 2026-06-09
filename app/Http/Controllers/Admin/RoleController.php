<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Support\Permissions;
use App\Support\ActivityLogger;

class RoleController extends Controller
{
    // Route group already restricts this controller to super admins.

    public function index()
    {
        $roles = Role::withCount('users')
            ->orderByDesc('is_super_admin')
            ->orderBy('display_name')
            ->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function create()
    {
        return view('admin.roles.create', [
            'catalog' => Permissions::catalog(),
            'actionLabels' => Permissions::actionLabels(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $role = Role::create([
            'name' => $this->uniqueSlug($data['display_name']),
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'permissions' => Permissions::sanitize($request->input('permissions', [])),
            'is_super_admin' => false,
        ]);

        ActivityLogger::log('role.created', $role, ['name' => $role->name]);

        return redirect()->route('admin.roles.index')->with('success', 'Role created successfully.');
    }

    public function edit(Role $role)
    {
        if ($role->is_super_admin) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'The Super Admin role is locked and cannot be edited.');
        }

        return view('admin.roles.edit', [
            'role' => $role,
            'catalog' => Permissions::catalog(),
            'actionLabels' => Permissions::actionLabels(),
        ]);
    }

    public function update(Request $request, Role $role)
    {
        if ($role->is_super_admin) {
            return redirect()->route('admin.roles.index')
                ->with('error', 'The Super Admin role is locked and cannot be edited.');
        }

        $data = $request->validate([
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'permissions' => 'array',
            'permissions.*' => 'string',
        ]);

        $role->update([
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'permissions' => Permissions::sanitize($request->input('permissions', [])),
        ]);

        ActivityLogger::log('role.updated', $role, ['name' => $role->name]);

        return redirect()->route('admin.roles.index')->with('success', 'Role updated successfully.');
    }

    public function destroy(Role $role)
    {
        if ($role->is_super_admin) {
            return back()->with('error', 'The Super Admin role cannot be deleted.');
        }

        if ($role->users()->count() > 0) {
            return back()->with('error', 'This role is assigned to one or more users. Reassign them before deleting it.');
        }

        $snapshot = $role->only(['id', 'name', 'display_name']);
        ActivityLogger::log('role.deleted', null, ['attributes' => $snapshot], $role->display_name);
        $role->delete();

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted successfully.');
    }

    /**
     * Build a unique snake_case slug for the role name.
     */
    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name, '_') ?: 'role';
        $slug = $base;
        $i = 1;
        while (Role::where('name', $slug)->exists()) {
            $slug = $base . '_' . (++$i);
        }
        return $slug;
    }
}
