@extends('layouts.admin')

@section('title', 'View Offer')
@section('page-title', 'Offer Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $offer->title }}</h2>
            @if($offer->title_ar)
                <p class="text-sm text-gray-500 mt-1" dir="rtl">{{ $offer->title_ar }}</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.offers.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back
            </a>
            <a href="{{ route('admin.offers.edit', $offer) }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit
            </a>
        </div>
    </div>

    {{-- Status bar --}}
    <div class="flex flex-wrap items-center gap-4 mb-6">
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
        <span class="text-sm text-gray-500">Order: <span class="font-medium text-gray-700">{{ $offer->sort_order }}</span></span>
        <span class="text-sm text-gray-500">
            @if($offer->validity)
                Valid until: <span class="font-medium text-gray-700">{{ $offer->validity->format('F d, Y') }}</span>
                ({{ $offer->is_expired ? 'expired ' : 'expires ' }}{{ $offer->validity->diffForHumans() }})
            @else
                <span class="font-medium text-gray-700">Permanent — no expiry</span>
            @endif
        </span>
    </div>

    {{-- Details --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Details</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description (English)</dt>
                <dd class="text-sm text-gray-800 whitespace-pre-wrap">{{ $offer->description }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description (Arabic)</dt>
                <dd class="text-sm text-gray-800 whitespace-pre-wrap" dir="rtl">{{ $offer->description_ar ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Created</dt>
                <dd class="text-sm text-gray-800">{{ $offer->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Updated</dt>
                <dd class="text-sm text-gray-800">{{ $offer->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
