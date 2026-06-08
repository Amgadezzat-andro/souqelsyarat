@extends('layouts.admin')

@section('title', 'Offers')
@section('page-title', 'Offers')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-semibold text-gray-900">Offers &amp; Services</h2>
        <p class="text-sm text-gray-500 mt-1">Manage the offers and services shown on the public Offers page.</p>
    </div>
    <a href="{{ route('admin.offers.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
        </svg>
        Add New Offer
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Title</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Validity</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Order</th>
                    <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-100">
                @forelse($offers as $offer)
                    <tr class="hover:bg-gray-50/60 transition">
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">{{ $offer->title }}</div>
                            @if($offer->title_ar)
                                <div class="text-sm text-gray-500" dir="rtl">{{ $offer->title_ar }}</div>
                            @endif
                            <div class="text-sm text-gray-400">{{ Str::limit($offer->description, 50) }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            @if($offer->validity)
                                <span class="text-gray-700">{{ $offer->validity->format('Y-m-d') }}</span>
                            @else
                                <span class="text-gray-400">Permanent</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if(!$offer->is_active)
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-gray-100 text-gray-600">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-gray-400"></span>Inactive
                                </span>
                            @elseif($offer->is_expired)
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-red-500"></span>Expired
                                </span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full bg-green-100 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 bg-green-500"></span>Active
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $offer->sort_order }}</td>
                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a href="{{ route('admin.offers.show', $offer) }}" class="text-gray-600 hover:text-gray-900 mr-3">View</a>
                            <a href="{{ route('admin.offers.edit', $offer) }}" class="text-brand-primary hover:underline mr-3">Edit</a>
                            <form action="{{ route('admin.offers.destroy', $offer) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this offer?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-16 text-center">
                            <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full bg-brand-primary/10 mb-4">
                                <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                                </svg>
                            </div>
                            <h3 class="text-base font-semibold text-gray-900">No offers yet</h3>
                            <p class="text-sm text-gray-500 mt-1">Create your first offer to display it on the website.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $offers->links() }}
</div>
@endsection
