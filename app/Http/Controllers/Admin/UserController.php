<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:users.view', only: ['index']),
            new Middleware('permission:users.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index()
    {
        $users = User::with('role')->orderBy('name')->paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $roles = $this->assignableRoles();
        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => ['required', Rule::in($this->assignableRoleIds())],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role_id' => $data['role_id'],
        ]);

        ActivityLogger::log('user.created', $user, ['email' => $user->email, 'role' => $user->role?->name]);

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorizeTarget($user);
        $roles = $this->assignableRoles();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $this->authorizeTarget($user);

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role_id' => ['required', Rule::in($this->assignableRoleIds())],
        ]);

        // Don't let the last super admin lose the super-admin role.
        if ($user->isSuperAdmin() && (int) $data['role_id'] !== (int) $user->role_id && $this->isLastSuperAdmin($user)) {
            return back()->withInput()->with('error', 'You cannot change the role of the last super admin.');
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role_id = $data['role_id'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        ActivityLogger::log('user.updated', $user, ['email' => $user->email, 'role' => $user->role?->name]);

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorizeTarget($user);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin($user)) {
            return back()->with('error', 'You cannot delete the last super admin.');
        }

        $snapshot = $user->only(['id', 'name', 'email']);
        ActivityLogger::log('user.deleted', null, ['attributes' => $snapshot], $user->email);
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Roles the current user may assign. Only super admins can assign the
     * super-admin role.
     */
    protected function assignableRoles()
    {
        $query = Role::orderByDesc('is_super_admin')->orderBy('display_name');
        if (!auth()->user()->isSuperAdmin()) {
            $query->where('is_super_admin', false);
        }
        return $query->get();
    }

    protected function assignableRoleIds(): array
    {
        return $this->assignableRoles()->pluck('id')->all();
    }

    /**
     * Non-super-admins may not edit/delete a super-admin user.
     */
    protected function authorizeTarget(User $user): void
    {
        if ($user->isSuperAdmin() && !auth()->user()->isSuperAdmin()) {
            abort(403, 'Only a super admin can manage another super admin.');
        }
    }

    protected function isLastSuperAdmin(User $user): bool
    {
        return $user->isSuperAdmin()
            && User::whereHas('role', fn ($q) => $q->where('is_super_admin', true))->count() <= 1;
    }
}
