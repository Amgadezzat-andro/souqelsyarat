@extends('layouts.app')

@section('content')
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-black via-gray-900 to-black text-white py-16" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #383636ff 100%);">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                {{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}
            </h1>
            <p class="text-gray-300 text-lg max-w-2xl">
                {{ app()->getLocale() === 'ar' 
                    ? 'اكتشف أحدث المقالات والنصائح حول السيارات، الصيانة، ونصائح الشراء والبيع' 
                    : 'Discover the latest articles and tips about cars, maintenance, and buying & selling advice' }}
            </p>
        </div>
    </section>

    <!-- Blog Posts Grid -->
    <section class="py-16">
        <div class="w-full px-4">
            @if($posts->count() > 0)
                <div class="grid grid-cols-1 gap-8">
                    @foreach($posts as $post)
                        <article class="bg-white rounded-xl shadow-md hover:shadow-xl transition duration-300 overflow-hidden flex flex-col scroll-animate group">
                            <div class="p-6 flex-1 flex flex-col">
                                <div class="flex items-center gap-3 text-sm text-gray-500 mb-3">
                                    <time datetime="{{ $post->published_at->toISOString() }}">
                                        {{ $post->published_at->format('M d, Y') }}
                                    </time>
                                    <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                    <span>{{ $post->reading_time }} {{ app()->getLocale() === 'ar' ? 'دقائق قراءة' : 'min read' }}</span>
                                </div>
                                
                                <div class="text-gray-700 leading-relaxed flex-1 {{ app()->getLocale() === 'ar' ? 'text-right' : 'text-left' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
                                    {!! $post->getLocalizedContent() !!}
                                </div>
                                
                                <a href="{{ route('blog.show', $post->slug) }}" 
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

                <!-- Pagination -->
                <div class="mt-12">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <svg class="w-24 h-24 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="text-2xl font-bold text-gray-700 mb-2">
                        {{ app()->getLocale() === 'ar' ? 'لا توجد مقالات بعد' : 'No Posts Yet' }}
                    </h3>
                    <p class="text-gray-500">
                        {{ app()->getLocale() === 'ar' 
                            ? 'سيتم إضافة مقالات جديدة قريباً' 
                            : 'New articles will be added soon' }}
                    </p>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endpush

