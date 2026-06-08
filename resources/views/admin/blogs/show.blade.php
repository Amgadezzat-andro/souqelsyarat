@extends('layouts.admin')

@section('title', 'View Blog Post')
@section('page-title', 'Blog Post Details')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b">
            <div class="flex items-center justify-between">
                <div class="flex-1">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">{{ $blog->title }}</h2>
                    @if($blog->slug)
                        <p class="text-sm text-gray-500">URL: <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-brand-primary hover:underline">{{ route('blog.show', $blog->slug) }}</a></p>
                    @endif
                </div>
                <div class="flex items-center gap-2">
                    @if($blog->status === 'published')
                        <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">Published</span>
                    @else
                        <span class="px-3 py-1 text-sm rounded-full bg-gray-100 text-gray-800">Draft</span>
                    @endif
                    <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="px-3 py-1 text-sm text-blue-600 hover:text-blue-800">
                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>

        <div class="p-6">
            <div class="space-y-6">
                @if($blog->featured_image)
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Featured Image</h3>
                        <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="Featured image" class="max-w-2xl rounded-lg border border-gray-300">
                    </div>
                @endif

                @if($blog->excerpt)
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Excerpt</h3>
                        <p class="text-gray-900">{{ $blog->excerpt }}</p>
                    </div>
                @endif

                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Content</h3>
                    <div class="prose max-w-none text-gray-900">
                        {!! $blog->content !!}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-6 pt-6 border-t">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Status</h3>
                        <p class="text-gray-900">
                            @if($blog->status === 'published')
                                <span class="px-2 py-1 text-sm rounded-full bg-green-100 text-green-800">Published</span>
                            @else
                                <span class="px-2 py-1 text-sm rounded-full bg-gray-100 text-gray-800">Draft</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Published Date</h3>
                        <p class="text-gray-900">
                            @if($blog->published_at)
                                {{ $blog->published_at->format('F d, Y H:i') }}
                            @else
                                <span class="text-gray-400">Not set</span>
                            @endif
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Views</h3>
                        <p class="text-gray-900">{{ number_format($blog->views) }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-2">Reading Time</h3>
                        <p class="text-gray-900">{{ $blog->reading_time }} minutes</p>
                    </div>
                </div>

                <!-- SEO Information -->
                @if($blog->meta_title || $blog->meta_description || $blog->meta_keywords || $blog->meta_image)
                    <div class="pt-6 border-t">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">SEO Information</h3>
                        <div class="space-y-4">
                            @if($blog->meta_title)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Title</h4>
                                    <p class="text-gray-900">{{ $blog->meta_title }}</p>
                                </div>
                            @endif

                            @if($blog->meta_description)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Description</h4>
                                    <p class="text-gray-900">{{ $blog->meta_description }}</p>
                                </div>
                            @endif

                            @if($blog->meta_keywords)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-1">Meta Keywords</h4>
                                    <p class="text-gray-900">{{ $blog->meta_keywords }}</p>
                                </div>
                            @endif

                            @if($blog->meta_image)
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-2">Meta Image</h4>
                                    <img src="{{ asset('storage/' . $blog->meta_image) }}" alt="Meta image" class="max-w-xs rounded-lg border border-gray-300">
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="grid grid-cols-2 gap-4 pt-6 border-t">
                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Created At</h3>
                        <p class="text-gray-900">{{ $blog->created_at->format('Y-m-d H:i') }}</p>
                    </div>

                    <div>
                        <h3 class="text-sm font-medium text-gray-500 mb-1">Updated At</h3>
                        <p class="text-gray-900">{{ $blog->updated_at->format('Y-m-d H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-6 bg-gray-50 border-t flex items-center justify-between">
            <div>
                <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="px-4 py-2 text-sm font-medium text-blue-600 bg-white border border-blue-300 rounded-lg hover:bg-blue-50">
                    View on Site
                </a>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                    Back to List
                </a>
                <a href="{{ route('admin.blogs.edit', $blog) }}" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
                    Edit Post
                </a>
            </div>
        </div>
    </div>
</div>

<style>
.prose {
    max-width: 100%;
}

.prose p {
    margin-bottom: 1rem;
}

.prose h1, .prose h2, .prose h3, .prose h4 {
    font-weight: 700;
    margin-top: 1.5rem;
    margin-bottom: 1rem;
}

.prose ul, .prose ol {
    margin-left: 1.5rem;
    margin-bottom: 1rem;
}

.prose li {
    margin-bottom: 0.5rem;
}

.prose img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
}
</style>
@endsection

