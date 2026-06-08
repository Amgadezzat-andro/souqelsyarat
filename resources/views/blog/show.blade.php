@extends('layouts.app')

@section('content')
    <!-- Breadcrumbs -->
    <nav class="bg-gray-50 border-b border-gray-200 py-4" aria-label="Breadcrumb">
        <div class="container mx-auto px-4">
            <ol class="flex items-center space-x-2 text-sm text-gray-600 {{ app()->getLocale() === 'ar' ? 'space-x-reverse flex-row-reverse' : '' }}">
                <li>
                    <a href="{{ route('home') }}" class="hover:text-brand-primary transition">
                        {{ __('navigation.home') }}
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </li>
                <li>
                    <a href="{{ route('blog.index') }}" class="hover:text-brand-primary transition">
                        {{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}
                    </a>
                </li>
                <li>
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                    </svg>
                </li>
                <li class="text-gray-900 font-medium truncate max-w-xs">
                    {{ $post->getLocalizedTitle() ?: ($post->title ?: $post->title_ar) }}
                </li>
            </ol>
        </div>
    </nav>

    <!-- Article Header -->
    <article class="py-8">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <!-- Article Meta -->
                <div class="flex items-center gap-4 text-sm text-gray-600 mb-6 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
                    <time datetime="{{ $post->published_at->toISOString() }}" class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $post->published_at->format('F d, Y') }}
                    </time>
                    <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                    <span class="flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $post->reading_time }} {{ app()->getLocale() === 'ar' ? 'دقائق قراءة' : 'min read' }}
                    </span>
                    @if($post->views > 0)
                        <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            {{ number_format($post->views) }} {{ app()->getLocale() === 'ar' ? 'مشاهدات' : 'views' }}
                        </span>
                    @endif
                </div>

                <!-- Article Title -->
                @if($post->getLocalizedTitle())
                    <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-6 leading-tight {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                        {{ $post->getLocalizedTitle() }}
                    </h1>
                @endif

                <!-- Featured Image -->
                @if($post->featured_image)
                    <div class="mb-8 rounded-xl overflow-hidden">
                        <img src="{{ asset('storage/' . $post->featured_image) }}" 
                             alt="{{ $post->getLocalizedTitle() ?: ($post->title ?: $post->title_ar) }}" 
                             class="w-full h-auto object-cover"
                             loading="eager">
                    </div>
                @endif

                <!-- Article Content -->
                <div class="prose prose-lg max-w-none mb-12 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                    {!! $post->getLocalizedContent() !!}
                </div>

                <!-- Share Buttons -->
                <div class="border-t border-gray-200 pt-8 mb-12">
                    <h3 class="text-lg font-semibold mb-4">
                        {{ app()->getLocale() === 'ar' ? 'شارك هذه المقالة' : 'Share this Article' }}
                    </h3>
                    <div class="flex items-center gap-4 {{ app()->getLocale() === 'ar' ? 'flex-row-reverse' : '' }}">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($post->url) }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-2 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                            </svg>
                            Facebook
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode($post->url) }}&text={{ urlencode($post->getLocalizedTitle() ?: ($post->title ?: $post->title_ar)) }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-2 px-4 py-2 bg-blue-400 text-white rounded-lg hover:bg-blue-500 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                            </svg>
                            Twitter
                        </a>
                        <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode($post->url) }}" 
                           target="_blank"
                           rel="noopener noreferrer"
                           class="flex items-center gap-2 px-4 py-2 bg-blue-700 text-white rounded-lg hover:bg-blue-800 transition">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                            LinkedIn
                        </a>
                        <button onclick="navigator.share({title: '{{ addslashes($post->getLocalizedTitle() ?: ($post->title ?: $post->title_ar)) }}', url: '{{ $post->url }}'})" 
                                class="flex items-center gap-2 px-4 py-2 bg-gray-700 text-white rounded-lg hover:bg-gray-800 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                            </svg>
                            {{ app()->getLocale() === 'ar' ? 'مشاركة' : 'Share' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </article>

    <!-- Related Posts -->
    @if($relatedPosts->count() > 0)
        <section class="py-16 bg-gray-50">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold mb-8">
                    {{ app()->getLocale() === 'ar' ? 'مقالات ذات صلة' : 'Related Articles' }}
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    @foreach($relatedPosts as $relatedPost)
                        <article class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden flex flex-col scroll-animate group">
                            <a href="{{ route('blog.show', $relatedPost->slug) }}" class="block relative aspect-video bg-gray-100 overflow-hidden">
                                @if($relatedPost->featured_image)
                                    <img src="{{ asset('storage/' . $relatedPost->featured_image) }}" 
                                         alt="{{ $relatedPost->getLocalizedTitle() ?: ($relatedPost->title ?: $relatedPost->title_ar) }}" 
                                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                                         loading="lazy">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-brand-primary/20 to-brand-primary/5">
                                        <svg class="w-16 h-16 text-brand-primary/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                    </div>
                                @endif
                            </a>
                            
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                                    <time datetime="{{ $relatedPost->published_at->toISOString() }}">
                                        {{ $relatedPost->published_at->format('M d, Y') }}
                                    </time>
                                    <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                    <span>{{ $relatedPost->reading_time }} {{ app()->getLocale() === 'ar' ? 'دقائق' : 'min' }}</span>
                                </div>
                                
                                @if($relatedPost->getLocalizedTitle())
                                    <h3 class="text-xl font-bold mb-3 line-clamp-2 group-hover:text-brand-primary transition {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                        <a href="{{ route('blog.show', $relatedPost->slug) }}">
                                            {{ $relatedPost->getLocalizedTitle() }}
                                        </a>
                                    </h3>
                                @endif
                                
                                @if($relatedPost->getLocalizedExcerpt())
                                    <p class="text-gray-600 mb-4 line-clamp-2 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                        {{ $relatedPost->getLocalizedExcerpt() }}
                                    </p>
                                @else
                                    <div class="text-gray-600 mb-4 line-clamp-3 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                        {!! Str::limit(strip_tags($relatedPost->getLocalizedContent()), 150) !!}
                                    </div>
                                @endif
                                
                                <a href="{{ route('blog.show', $relatedPost->slug) }}" 
                                   class="inline-flex items-center gap-2 text-brand-primary font-semibold hover:gap-3 transition-all">
                                    {{ app()->getLocale() === 'ar' ? 'اقرأ المزيد' : 'Read More' }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<style>
.prose {
    color: #374151;
}

.prose h1, .prose h2, .prose h3, .prose h4 {
    color: #111827;
    font-weight: 700;
    margin-top: 2em;
    margin-bottom: 1em;
}

.prose h1 {
    font-size: 2.25em;
}

.prose h2 {
    font-size: 1.875em;
}

.prose h3 {
    font-size: 1.5em;
}

.prose p {
    margin-bottom: 1.25em;
    line-height: 1.75;
}

.prose a {
    color: #E26A18;
    text-decoration: underline;
}

.prose a:hover {
    color: #c55a15;
}

.prose ul, .prose ol {
    margin-bottom: 1.25em;
    padding-left: 1.625em;
}

.prose li {
    margin-bottom: 0.5em;
}

.prose img {
    border-radius: 0.5rem;
    margin: 2em 0;
}

.prose blockquote {
    border-left: 4px solid #E26A18;
    padding-left: 1em;
    margin: 1.5em 0;
    font-style: italic;
    color: #6B7280;
}

.prose code {
    background-color: #F3F4F6;
    padding: 0.125em 0.375em;
    border-radius: 0.25rem;
    font-size: 0.875em;
}

.prose pre {
    background-color: #1F2937;
    color: #F9FAFB;
    padding: 1em;
    border-radius: 0.5rem;
    overflow-x: auto;
    margin: 1.5em 0;
}

.prose pre code {
    background-color: transparent;
    padding: 0;
    color: inherit;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush

