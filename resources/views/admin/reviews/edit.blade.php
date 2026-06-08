@extends('layouts.admin')

@section('title', 'Edit Review')
@section('page-title', 'Edit Review')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">Edit Review</h2>
            <p class="text-sm text-gray-500 mt-1">Update this customer review.</p>
        </div>
        <a href="{{ route('admin.reviews.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Back
        </a>
    </div>

    <form action="{{ route('admin.reviews.update', $review) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        {{-- Content --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Review Content</h3>
            <div class="space-y-5">
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1.5">Title <span class="text-red-500">*</span></label>
                    <input type="text" id="title" name="title" value="{{ old('title', $review->title) }}" required placeholder="e.g., Great Service Experience"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('title') border-red-400 @enderror">
                    @error('title') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="reviewer_name" class="block text-sm font-medium text-gray-700 mb-1.5">Reviewer Name <span class="text-red-500">*</span></label>
                    <input type="text" id="reviewer_name" name="reviewer_name" value="{{ old('reviewer_name', $review->reviewer_name) }}" required placeholder="e.g., John Doe"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('reviewer_name') border-red-400 @enderror">
                    @error('reviewer_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700 mb-1.5">Description</label>
                    <textarea id="description" name="description" rows="4" placeholder="Optional testimonial text"
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('description') border-red-400 @enderror">{{ old('description', $review->description) }}</textarea>
                    @error('description') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Media & Rating --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Media &amp; Rating</h3>
            <div class="space-y-5">
                <div>
                    <label for="video_url" class="block text-sm font-medium text-gray-700 mb-1.5">Video URL</label>
                    <input type="url" id="video_url" name="video_url" value="{{ old('video_url', $review->video_url) }}" placeholder="YouTube, Vimeo, or direct video URL"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('video_url') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">Supports YouTube, Vimeo, or direct video links.</p>
                    @error('video_url') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div x-data="{ rating: {{ old('rating', $review->rating) }} }">
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Rating <span class="text-red-500">*</span></label>
                    <input type="hidden" name="rating" :value="rating">
                    <div class="flex items-center gap-2">
                        <template x-for="i in 5" :key="i">
                            <button type="button" @click="rating = i" class="focus:outline-none">
                                <svg class="w-8 h-8 transition-transform hover:scale-110" :class="i <= rating ? 'text-yellow-400' : 'text-gray-200'" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            </button>
                        </template>
                        <span class="ml-2 text-sm font-medium text-gray-600"><span x-text="rating"></span> / 5</span>
                    </div>
                    @error('rating') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>
        </div>

        {{-- Settings --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Settings</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 items-start">
                <div>
                    <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-1.5">Sort Order</label>
                    <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $review->sort_order) }}" min="0"
                           class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-brand-primary focus:ring-brand-primary @error('sort_order') border-red-400 @enderror">
                    <p class="mt-1.5 text-xs text-gray-500">Lower numbers appear first.</p>
                    @error('sort_order') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1.5">Visibility</label>
                    <label class="inline-flex items-center gap-2.5 px-4 py-2.5 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $review->is_active) ? 'checked' : '' }}
                               class="rounded border-gray-300 text-brand-primary focus:ring-brand-primary">
                        <span class="text-sm text-gray-700">Active (visible on frontend)</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3">
            <a href="{{ route('admin.reviews.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">Cancel</a>
            <button type="submit" class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Update Review
            </button>
        </div>
    </form>
</div>
@endsection
