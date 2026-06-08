@extends('layouts.app')

@section('title', (app()->getLocale() === 'ar' ? 'نتائج البحث' : 'Search Results') . ($query ? ' - ' . $query : '') . ' - ' . __('navigation.site_name'))

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">
            {{ app()->getLocale() === 'ar' ? 'نتائج البحث' : 'Search Results' }}
            @if($query)
                <span class="text-brand-primary">"{{ $query }}"</span>
            @endif
        </h1>

        @if($total > 0)
            <p class="text-gray-600 mb-6">
                {{ app()->getLocale() === 'ar' ? 'تم العثور على' : 'Found' }} 
                <span class="font-semibold">{{ $total }}</span> 
                {{ app()->getLocale() === 'ar' ? 'نتيجة' : 'results' }}
            </p>

            <!-- Cars Results -->
            @if($cars->count() > 0)
                <section class="mb-12">
                    <h2 class="text-2xl font-bold mb-6">
                        {{ app()->getLocale() === 'ar' ? 'السيارات' : 'Cars' }} 
                        <span class="text-lg font-normal text-gray-500">({{ $cars->count() }})</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach($cars as $car)
                            <div class="border rounded-xl overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1 bg-white">
                                <a href="{{ route('cars.show', $car) }}" class="block">
                                    <div class="relative aspect-video bg-gray-100 overflow-hidden">
                                        @php
                                            $thumb = $car->primary_image_url ?? ($car->main_image ? asset('storage/' . $car->main_image) : null);
                                        @endphp
                                        @if($thumb)
                                            <img src="{{ $thumb }}" alt="{{ $car->image_alt_text ?? ($car->carModel->brand->name . ' ' . $car->carModel->name) }}" loading="lazy" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">{{ app()->getLocale() === 'ar' ? 'لا توجد صورة' : 'No Image' }}</div>
                                        @endif
                                    </div>
                                </a>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2">
                                        {{ $car->carModel->brand->name }} {{ $car->carModel->name }}
                                    </h3>
                                    <p class="text-gray-600 mb-2">{{ $car->trim }}</p>
                                    <p class="text-gray-600 mb-2">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year' }}: {{ $car->year }}</p>
                                    <p class="text-xl font-bold mb-4">@price($car->price)</p>
                                    <a href="{{ route('cars.show', $car) }}" class="block w-full text-center bg-brand-primary text-white px-4 py-2 rounded hover:bg-brand-primary/90 transition">
                                        {{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Blog Results -->
            @if($blogs->count() > 0)
                <section class="mb-12">
                    <h2 class="text-2xl font-bold mb-6">
                        {{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }} 
                        <span class="text-lg font-normal text-gray-500">({{ $blogs->count() }})</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($blogs as $blog)
                            <article class="border rounded-lg overflow-hidden hover:shadow-lg transition bg-white">
                                <a href="{{ $blog->url }}" class="block">
                                    <div class="relative aspect-video bg-gray-100 overflow-hidden">
                                        <img src="{{ $blog->featured_image_url }}" alt="{{ $blog->getLocalizedTitle() }}" loading="lazy" class="w-full h-full object-cover">
                                    </div>
                                </a>
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-2">
                                        <a href="{{ $blog->url }}" class="hover:text-brand-primary transition">
                                            {{ $blog->getLocalizedTitle() }}
                                        </a>
                                    </h3>
                                    <p class="text-gray-600 mb-4 line-clamp-3">{{ $blog->getLocalizedExcerpt() }}</p>
                                    <a href="{{ $blog->url }}" class="text-brand-primary hover:underline font-semibold">
                                        {{ app()->getLocale() === 'ar' ? 'اقرأ المزيد' : 'Read More' }} →
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Offers Results -->
            @if($offers->count() > 0)
                <section class="mb-12">
                    <h2 class="text-2xl font-bold mb-6">
                        {{ app()->getLocale() === 'ar' ? 'العروض' : 'Offers' }} 
                        <span class="text-lg font-normal text-gray-500">({{ $offers->count() }})</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($offers as $offer)
                            <div class="border rounded-lg p-6 hover:shadow-lg transition bg-white">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 bg-brand-primary/10 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-lg">{{ $offer->title }}</h3>
                                </div>
                                <p class="text-gray-600 mb-4">{{ $offer->description }}</p>
                                <a href="{{ route('offers.index') }}#offer-{{ $offer->id }}" class="text-brand-primary hover:underline font-semibold">
                                    {{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }} →
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Home Page Headings Results -->
            @if(isset($headings) && count($headings) > 0)
                <section class="mb-12">
                    <h2 class="text-2xl font-bold mb-6">
                        {{ app()->getLocale() === 'ar' ? 'صفحة الرئيسية' : 'Home Page' }} 
                        <span class="text-lg font-normal text-gray-500">({{ count($headings) }})</span>
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($headings as $heading)
                            <div class="border rounded-lg p-6 hover:shadow-lg transition bg-white">
                                <div class="flex items-center gap-4 mb-4">
                                    <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                        </svg>
                                    </div>
                                    <h3 class="font-bold text-lg">{{ $heading['title'] }}</h3>
                                </div>
                                <p class="text-gray-600 mb-4">{{ $heading['description'] ?? '' }}</p>
                                <a href="{{ $heading['url'] }}" class="text-brand-primary hover:underline font-semibold">
                                    {{ app()->getLocale() === 'ar' ? 'عرض الصفحة' : 'View Page' }} →
                                </a>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        @else
            <div class="text-center py-16 px-4">
                <div class="max-w-md mx-auto">
                    <div class="mb-6">
                        <svg class="w-32 h-32 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <h2 class="text-3xl font-bold mb-4 text-gray-800">{{ app()->getLocale() === 'ar' ? 'لم يتم العثور على نتائج' : 'No Results Found' }}</h2>
                    <div class="bg-gray-50 rounded-lg p-6 mb-6">
                        <p class="text-gray-600 mb-2">
                            {{ app()->getLocale() === 'ar' ? 'عذراً، لم نتمكن من العثور على أي نتائج لـ' : 'Sorry, we couldn\'t find any results for' }}
                        </p>
                        <p class="text-lg font-semibold text-gray-800 bg-white rounded px-4 py-2 inline-block">
                            "{{ $query }}"
                        </p>
                    </div>
                    <div class="space-y-4">
                        <p class="text-gray-600 mb-6">
                            {{ app()->getLocale() === 'ar' ? 'جرب البحث بكلمات مختلفة أو تصفح خياراتنا:' : 'Try searching with different keywords or browse our options:' }}
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            <a href="{{ route('cars.index') }}" class="bg-brand-primary text-white px-8 py-3 rounded-lg hover:bg-brand-primary/90 transition font-semibold shadow-md hover:shadow-lg">
                                {{ app()->getLocale() === 'ar' ? 'تصفح السيارات' : 'Browse Cars' }}
                            </a>
                            <a href="{{ route('home') }}" class="bg-gray-200 text-gray-800 px-8 py-3 rounded-lg hover:bg-gray-300 transition font-semibold">
                                {{ app()->getLocale() === 'ar' ? 'العودة للرئيسية' : 'Back to Home' }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection

