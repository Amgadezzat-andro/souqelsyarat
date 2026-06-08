@extends('layouts.admin')

@section('title', 'View Banner')
@section('page-title', 'Banner Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $banner->title }}</h2>
            @if($banner->title_ar)
                <p class="text-sm text-gray-500 mt-1" dir="rtl">{{ $banner->title_ar }}</p>
            @endif
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.banners.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back
            </a>
            <a href="{{ route('admin.banners.edit', $banner) }}"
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
        <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
            <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $banner->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
            {{ $banner->is_active ? 'Active' : 'Inactive' }}
        </span>
        <span class="text-sm text-gray-500">Sort order: <span class="font-medium text-gray-700">{{ $banner->sort_order }}</span></span>
        <span class="text-sm text-gray-500">Created: <span class="font-medium text-gray-700">{{ $banner->created_at->format('M d, Y') }}</span></span>
    </div>

    {{-- Media --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        @if($banner->video)
            <div class="lg:col-span-3 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Video</p>
                <video src="{{ $banner->video_url }}" controls muted
                       class="w-full max-h-[420px] rounded-lg ring-1 ring-gray-200 bg-gray-900"></video>
            </div>
        @endif
        @if($banner->desktop_image)
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Desktop</p>
                <img src="{{ $banner->desktop_image_url }}" alt="Desktop banner" class="w-full rounded-lg ring-1 ring-gray-200">
            </div>
        @endif
        @if($banner->mobile_image)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
                <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Mobile</p>
                <img src="{{ $banner->mobile_image_url }}" alt="Mobile banner" class="w-full max-w-[220px] mx-auto rounded-lg ring-1 ring-gray-200">
            </div>
        @endif
    </div>

    {{-- Details --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Details</h3>
        <dl class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-5">
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description (English)</dt>
                <dd class="text-sm text-gray-800">{{ $banner->description ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description (Arabic)</dt>
                <dd class="text-sm text-gray-800" dir="rtl">{{ $banner->description_ar ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Button Text (English)</dt>
                <dd class="text-sm text-gray-800">{{ $banner->button_text ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Button Text (Arabic)</dt>
                <dd class="text-sm text-gray-800" dir="rtl">{{ $banner->button_text_ar ?: '—' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Link URL</dt>
                <dd class="text-sm">
                    @if($banner->link_url)
                        <a href="{{ $banner->link_url }}" target="_blank" class="text-brand-primary hover:underline break-all">{{ $banner->link_url }}</a>
                    @else
                        <span class="text-gray-800">—</span>
                    @endif
                </dd>
            </div>
        </dl>
    </div>
</div>
@endsection
