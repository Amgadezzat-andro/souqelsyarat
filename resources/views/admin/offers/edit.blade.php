@extends('layouts.admin')

@section('title', 'Edit Offer')
@section('page-title', 'Edit Offer')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Edit Offer</h2>
            <p class="text-sm text-gray-500 mt-1">Update this offer or service.</p>
        </div>
        <a href="{{ route('admin.offers.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
        </a>
    </div>

    <form action="{{ route('admin.offers.update', $offer) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Content --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Content</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Title (English) <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $offer->title) }}" required
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('title') border-red-400 @enderror">
                    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="title_ar" class="block text-sm font-medium text-gray-700 mb-1.5">Title (Arabic)</label>
                    <input type="text" id="title_ar" name="title_ar" value="{{ old('title_ar', $offer->title_ar) }}" dir="rtl"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('title_ar') border-red-400 @enderror">
                    @error('title_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description (English) <span class="text-red-500">*</span></label>
                    <textarea id="description" name="description" rows="4" required
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('description') border-red-400 @enderror">{{ old('description', $offer->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description_ar" class="block text-sm font-medium text-gray-700 mb-1.5">Description (Arabic)</label>
                    <textarea id="description_ar" name="description_ar" rows="4" dir="rtl"
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('description_ar') border-red-400 @enderror">{{ old('description_ar', $offer->description_ar) }}</textarea>
                    @error('description_ar') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                <div>
                    <label for="validity" class="block text-sm font-medium text-gray-700 mb-1.5">Valid Until</label>
                    <input type="date" id="validity" name="validity" value="{{ old('validity', optional($offer->validity)->format('Y-m-d')) }}"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('validity') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">Leave empty for a permanent offer/service (no expiry).</p>
                    @error('validity') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $offer->sort_order) }}" min="0"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('sort_order') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">Lower numbers appear first.</p>
                    @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $offer->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm text-gray-700">Active (show on website)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.offers.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Update Offer
            </button>
        </div>
    </form>
</div>
@endsection
