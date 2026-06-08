@extends('layouts.admin')

@section('title', 'Leads')
@section('page-title', 'Leads Management')

@section('content')
<!-- Lead Stats -->
<div class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
    <div class="bg-brand-dark text-white rounded-lg shadow p-4">
        <p class="text-sm text-brand-primary/80">New Leads</p>
        <p class="text-3xl font-bold">{{ \App\Models\Lead::where('status', 'new')->count() }}</p>
    </div>
    <div class="bg-amber-600/90 text-white rounded-lg shadow p-4">
        <p class="text-sm text-amber-100">Contacted</p>
        <p class="text-3xl font-bold">{{ \App\Models\Lead::where('status', 'contacted')->count() }}</p>
    </div>
    <div class="bg-emerald-600/90 text-white rounded-lg shadow p-4">
        <p class="text-sm text-emerald-100">Converted</p>
        <p class="text-3xl font-bold">{{ \App\Models\Lead::where('status', 'converted')->count() }}</p>
    </div>
    <div class="bg-red-600/90 text-white rounded-lg shadow p-4">
        <p class="text-sm text-red-100">Lost</p>
        <p class="text-3xl font-bold">{{ \App\Models\Lead::where('status', 'lost')->count() }}</p>
    </div>
</div>

<div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
    <div class="flex flex-wrap gap-3">
        <form method="GET" class="flex flex-wrap gap-3">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by name, phone..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">

            <select name="type" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">
                <option value="">All Types</option>
                <option value="buy" {{ request('type') == 'buy' ? 'selected' : '' }}>💰 Buy</option>
                <option value="sell" {{ request('type') == 'sell' ? 'selected' : '' }}>🚗 Sell</option>
                <option value="financing" {{ request('type') == 'financing' ? 'selected' : '' }}>💳 Financing</option>
            </select>

            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-brand-primary focus:border-brand-primary">
                <option value="">All Status</option>
                <option value="new" {{ request('status') == 'new' ? 'selected' : '' }}>🆕 New</option>
                <option value="contacted" {{ request('status') == 'contacted' ? 'selected' : '' }}>📞 Contacted</option>
                <option value="converted" {{ request('status') == 'converted' ? 'selected' : '' }}>✅ Converted</option>
                <option value="lost" {{ request('status') == 'lost' ? 'selected' : '' }}>❌ Lost</option>
            </select>

            <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-gray-700 rounded-lg hover:bg-gray-800 transition">
                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                </svg>
                Filter
            </button>

            @if(request('type') || request('status') || request('search'))
                <a href="{{ route('admin.leads.index') }}" class="px-5 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition">
                    ✕ Clear
                </a>
            @endif
        </form>
    </div>

    <a href="{{ route('admin.leads.export') }}" class="inline-flex items-center px-5 py-2.5 text-sm font-medium text-white bg-gradient-to-r from-green-600 to-green-700 rounded-lg hover:from-green-700 hover:to-green-800 shadow-lg hover:shadow-xl transition-all duration-200">
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
        </svg>
        Export CSV
    </a>
</div>

<div class="bg-white rounded-xl shadow-lg overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Details</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($leads as $lead)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">{{ $lead->name }}</div>
                        <div class="text-sm text-gray-500">{{ $lead->phone }}</div>
                        @if($lead->email)
                            <div class="text-sm text-gray-500">{{ $lead->email }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 text-xs rounded-full
                            {{ $lead->type === 'buy' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                            {{ $lead->type === 'sell' ? 'bg-purple-100 text-purple-800' : '' }}
                            {{ $lead->type === 'financing' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        ">
                            {{ ucfirst($lead->type) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        @if($lead->type === 'buy')
                            <div class="text-sm text-gray-900">Budget: @price($lead->budget)</div>
                            @if($lead->brand || $lead->model)
                                <div class="text-sm text-gray-500">{{ $lead->brand }} {{ $lead->model }}</div>
                            @endif
                        @elseif($lead->type === 'sell')
                            <div class="text-sm text-gray-900">{{ $lead->brand }} {{ $lead->model }}</div>
                            <div class="text-sm text-gray-500">{{ $lead->year }} • {{ number_format($lead->mileage) }} km</div>
                        @else
                            <div class="text-sm text-gray-900">Amount: @price($lead->amount)</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <select
                            onchange="updateStatus({{ $lead->id }}, this.value)"
                            class="px-2 py-1 text-xs rounded-full border-0
                                {{ $lead->status === 'new' ? 'bg-brand-primary/10 text-brand-primary' : '' }}
                                {{ $lead->status === 'contacted' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                {{ $lead->status === 'converted' ? 'bg-green-100 text-green-800' : '' }}
                                {{ $lead->status === 'lost' ? 'bg-red-100 text-red-800' : '' }}
                            "
                        >
                            <option value="new" {{ $lead->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="contacted" {{ $lead->status === 'contacted' ? 'selected' : '' }}>Contacted</option>
                            <option value="converted" {{ $lead->status === 'converted' ? 'selected' : '' }}>Converted</option>
                            <option value="lost" {{ $lead->status === 'lost' ? 'selected' : '' }}>Lost</option>
                        </select>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $lead->created_at->format('Y-m-d') }}</div>
                        <div class="text-sm text-gray-500">{{ $lead->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.leads.show', $lead) }}" class="text-brand-primary hover:underline mr-3">View</a>
                        <form action="{{ route('admin.leads.destroy', $lead) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this lead?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No leads found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $leads->links() }}
</div>

@push('scripts')
<script>
function updateStatus(leadId, status) {
    fetch(`/admin/leads/${leadId}/status`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => console.error('Error:', error));
}
</script>
@endpush
@endsection
