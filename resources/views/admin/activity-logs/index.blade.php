@extends('layouts.admin')

@section('title','Activity Logs')
@section('page-title','Activity Logs')

@section('content')
<div class="bg-white shadow rounded-lg p-6">
    <h2 class="text-lg font-semibold mb-4">Recent Activity</h2>
    <div class="overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-3 py-2 text-left">Time</th>
                    <th class="px-3 py-2 text-left">User</th>
                    <th class="px-3 py-2 text-left">Action</th>
                    <th class="px-3 py-2 text-left">Subject</th>
                    <th class="px-3 py-2 text-left">Changes</th>
                    <th class="px-3 py-2 text-left">IP</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse($logs as $log)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 whitespace-nowrap text-gray-700">{{ $log->created_at?->format('Y-m-d H:i:s') }}</td>
                    <td class="px-3 py-2 whitespace-nowrap">{{ $log->user?->name ?? '—' }}</td>
                    <td class="px-3 py-2 whitespace-nowrap"><span class="px-2 py-0.5 rounded bg-brand-primary/10 text-brand-primary">{{ $log->action }}</span></td>
                    <td class="px-3 py-2 whitespace-nowrap">{{ $log->subject_label ?? $log->subject_type }}</td>
                    <td class="px-3 py-2 max-w-xs">
                        @php $c=$log->changes; @endphp
                        @if(is_array($c))
                            <pre class="text-[10px] leading-tight bg-gray-100 rounded p-2 overflow-x-auto">{{ json_encode($c, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) }}</pre>
                        @endif
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap text-xs text-gray-500">{{ $log->ip_address }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-6 text-center text-gray-500">No activity logged yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $logs->links() }}</div>
</div>
@endsection
