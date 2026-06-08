@extends('layouts.admin')

@section('title', 'View Review')
@section('page-title', 'Review Details')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">{{ $review->title }}</h2>
            <p class="text-sm text-gray-500 mt-1">by {{ $review->reviewer_name }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.reviews.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back
            </a>
            <a href="{{ route('admin.reviews.edit', $review) }}"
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
        <span class="inline-flex items-center px-3 py-1 text-xs font-medium rounded-full {{ $review->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
            <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $review->is_active ? 'bg-green-500' : 'bg-gray-400' }}"></span>
            {{ $review->is_active ? 'Active' : 'Inactive' }}
        </span>
        <div class="flex items-center">
            @for($i = 1; $i <= 5; $i++)
                <svg class="w-5 h-5 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                </svg>
            @endfor
            <span class="ml-2 text-sm text-gray-600">({{ $review->rating }}/5)</span>
        </div>
        <span class="text-sm text-gray-500">Order: <span class="font-medium text-gray-700">{{ $review->sort_order }}</span></span>
    </div>

    {{-- Video --}}
    @if($review->video_url)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Video Review</h3>
            <div class="relative rounded-lg overflow-hidden bg-black" style="padding-bottom: 56.25%; height: 0;">
                @if($review->isYouTube() || $review->isVimeo())
                    <iframe src="{{ $review->youtube_embed_url }}" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen
                            class="absolute top-0 left-0 w-full h-full"></iframe>
                @else
                    <video controls class="absolute top-0 left-0 w-full h-full">
                        <source src="{{ $review->video_url }}" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                @endif
            </div>
            <p class="mt-3 text-sm">
                <a href="{{ $review->video_url }}" target="_blank" class="text-brand-primary hover:underline break-all">{{ $review->video_url }}</a>
            </p>
        </div>
    @endif

    {{-- Details --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
        <h3 class="text-sm font-semibold text-gray-900 mb-4 pb-3 border-b border-gray-100">Details</h3>
        @if($review->description)
            <div class="mb-6">
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Description</dt>
                <dd class="text-sm text-gray-800 whitespace-pre-wrap">{{ $review->description }}</dd>
            </div>
        @endif
        <dl class="grid grid-cols-2 md:grid-cols-4 gap-x-8 gap-y-5">
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Rating</dt>
                <dd class="text-sm text-gray-800">{{ $review->rating }} / 5</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Status</dt>
                <dd class="text-sm text-gray-800">{{ $review->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Created</dt>
                <dd class="text-sm text-gray-800">{{ $review->created_at->format('Y-m-d H:i') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-1">Updated</dt>
                <dd class="text-sm text-gray-800">{{ $review->updated_at->format('Y-m-d H:i') }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
