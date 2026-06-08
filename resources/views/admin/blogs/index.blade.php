@extends('layouts.admin')

@section('title', 'Blog Posts')
@section('page-title', 'Blog Posts')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <a href="{{ route('admin.blogs.create') }}" class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">
        + Add New Blog Post
    </a>
    
    <form method="GET" action="{{ route('admin.blogs.index') }}" class="flex items-center gap-2">
        <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
            <option value="">All Statuses</option>
            <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ request('status') === 'published' ? 'selected' : '' }}>Published</option>
        </select>
        <button type="submit" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
            Filter
        </button>
        @if(request('status'))
            <a href="{{ route('admin.blogs.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
                Clear
            </a>
        @endif
    </form>
</div>

@if(session('success'))
    <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-lg shadow overflow-hidden">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Title</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Published Date</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Views</th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created</th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
            </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200">
            @forelse($blogs as $blog)
                <tr>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">
                            @if($blog->title || $blog->title_ar)
                                {{ $blog->title ?: $blog->title_ar }}
                                @if($blog->title && $blog->title_ar)
                                    <span class="text-xs text-gray-400 ml-2">(EN/AR)</span>
                                @elseif($blog->title_ar)
                                    <span class="text-xs text-gray-400 ml-2">(AR)</span>
                                @else
                                    <span class="text-xs text-gray-400 ml-2">(EN)</span>
                                @endif
                            @else
                                <span class="text-gray-400">No title - Content only</span>
                            @endif
                        </div>
                        <div class="text-sm text-gray-500">
                            {{ 
                                Str::limit($blog->excerpt ?: $blog->excerpt_ar, 60) ?: 
                                Str::limit(strip_tags($blog->content ?: $blog->content_ar), 60) 
                            }}
                        </div>
                        @if($blog->slug)
                            <div class="text-xs text-gray-400 mt-1">/blog/{{ $blog->slug }}</div>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($blog->status === 'published')
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Published</span>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">Draft</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            @if($blog->published_at)
                                {{ \Carbon\Carbon::parse($blog->published_at)->format('Y-m-d') }}
                            @else
                                <span class="text-gray-400">Not set</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ number_format($blog->views) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $blog->created_at->format('Y-m-d') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('blog.show', $blog->slug) }}" target="_blank" class="text-blue-600 hover:text-blue-900 mr-3" title="View on site">
                            <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                        <a href="{{ route('admin.blogs.show', $blog) }}" class="text-gray-600 hover:text-gray-900 mr-3">View</a>
                        <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-brand-primary hover:underline mr-3">Edit</a>
                        <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this blog post? This action cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">No blog posts found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $blogs->links() }}
</div>
@endsection

