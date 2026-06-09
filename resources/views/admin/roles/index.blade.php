@extends('layouts.admin')

@section('title', 'Roles & Permissions')
@section('page-title', 'Roles & Permissions')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">Roles</h2>
        <p class="text-sm text-gray-500 mt-1">Define roles and the sections each role can view or manage.</p>
    </div>
    <a href="{{ route('admin.roles.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add Role
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Role</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Access</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Users</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @foreach($roles as $role)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-gray-900">{{ $role->display_name }}</span>
                                @if($role->is_super_admin)
                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium rounded-full bg-amber-100 text-amber-700">Locked</span>
                                @endif
                            </div>
                            @if($role->description)
                                <div class="text-xs text-gray-500 mt-0.5">{{ $role->description }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            @if($role->is_super_admin)
                                <span class="text-sm text-gray-700">Full access (everything)</span>
                            @else
                                <span class="text-sm text-gray-600">{{ count($role->permissions ?? []) }} permission(s)</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $role->users_count }}</td>
                        <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                            @if($role->is_super_admin)
                                <span class="text-gray-300" title="The Super Admin role is locked">Locked</span>
                            @else
                                <a href="{{ route('admin.roles.edit', $role) }}" class="text-brand-primary hover:underline mr-3">Edit</a>
                                <form action="{{ route('admin.roles.destroy', $role) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this role? This cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
