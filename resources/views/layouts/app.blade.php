<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- SEO Meta Tags -->
    <x-seo-meta 
        :title="$seoTitle ?? null"
        :description="$seoDescription ?? null"
        :keywords="$seoKeywords ?? null"
        :image="$seoImage ?? null"
        :url="$seoUrl ?? null"
        :type="$seoType ?? 'website'"
        :price="$seoPrice ?? null"
        :currency="$seoCurrency ?? 'EGP'"
        :availability="$seoAvailability ?? null"
        :brand="$seoBrand ?? null"
        :model="$seoModel ?? null"
        :year="$seoYear ?? null"
        :mileage="$seoMileage ?? null"
        :fuel_type="$seoFuelType ?? null"
        :transmission="$seoTransmission ?? null"
        :condition="$seoCondition ?? null"
        :published_time="$seoPublishedTime ?? null"
        :expires_time="$seoExpiresTime ?? null"
        :structured_data="$seoStructuredData ?? null"
        :breadcrumbs="$seoBreadcrumbs ?? null"
    />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="{{ mix('css/app.css') }}" rel="stylesheet">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom styles for screens less than 400px */
        @media (max-width: 400px) {
            #search-input {
                max-width: calc(100vw - 100px) !important;
                font-size: 14px;
            }
        }
        
        /* Custom breakpoint for 1150px - show mobile navbar */
        @media (max-width: 1150px) {
            .desktop-nav {
                display: none !important;
            }
            .mobile-nav-toggle {
                display: flex !important;
            }
        }
        
        @media (min-width: 1151px) {
            .desktop-nav {
                display: flex !important;
            }
            .mobile-nav-toggle {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-white" x-data="{
    mobileMenuOpen: false,
    searchOpen: false,
    searchQuery: '',
    searchResults: null,
    searchLoading: false,
    searchTimeout: null,
    
    performSearch(query) {
        if (!query || query.trim().length === 0) {
            this.searchResults = null;
            this.searchLoading = false;
            return;
        }
        
        this.searchLoading = true;
        this.searchResults = null;
        
        if (this.searchTimeout) {
            clearTimeout(this.searchTimeout);
        }
        
        this.searchTimeout = setTimeout(() => {
            fetch(`{{ route('search') }}?q=${encodeURIComponent(query)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                this.searchResults = data;
                this.searchLoading = false;
            })
            .catch(error => {
                console.error('Search error:', error);
                this.searchLoading = false;
                this.searchResults = { total: 0, cars: [], blogs: [], offers: [] };
            });
        }, 300);
    },
    
    submitSearch(query) {
        if (query && query.trim().length > 0) {
            window.location.href = `{{ route('search') }}?q=${encodeURIComponent(query)}`;
        }
    },
    
    formatPrice(price) {
        return new Intl.NumberFormat('en-EG', { 
            style: 'currency', 
            currency: 'EGP', 
            minimumFractionDigits: 0 
        }).format(price);
    }
}" x-init="
    $watch('searchOpen', value => {
        if (value) {
            $nextTick(() => {
                const input = document.getElementById('search-input');
                if (input) input.focus();
            });
        } else {
            searchQuery = '';
            searchResults = null;
            searchLoading = false;
        }
    });
">
    <style>
        /* Mobile nav: make hover color the brand orange for better contrast */
        .mobile-nav a { color: #fff; }
        .mobile-nav a:hover { color: rgb(226, 106, 24) !important; }
    </style>
    <!-- Inline global scroll-animate styles (temporary, no build required) -->
    <style>
        /* WhatsApp icon animations */
        .whatsapp-btn { will-change: transform, opacity; }
        .whatsapp-btn .whatsapp-svg {
            display: inline-block;
            transition: transform 260ms cubic-bezier(.2,.8,.2,1), opacity 700ms ease, filter 260ms ease;
            animation: whatsappPulse 3s ease-in-out  forwards;
            transform-origin: center center;
        }
        .whatsapp-btn:hover .whatsapp-svg,
        .whatsapp-btn:focus .whatsapp-svg {
            transform: scale(1.12) rotate(18deg);
            filter: drop-shadow(0 8px 18px rgba(0,0,0,.35));
            animation-play-state: paused; /* pause subtle idle animation on hover */
        }
        @keyframes whatsappPulse {
            0%   { opacity: 1; transform: scale(1.5) rotate(360deg); }
            45%  { opacity: 0.7; transform: scale(2) rotate(-6deg); }
            100% { opacity: 1; transform: scale(1) rotate(0deg); }
        }
        @media (prefers-reduced-motion: reduce) {
            .whatsapp-btn .whatsapp-svg { animation: none !important; transition: none !important; transform: none !important; }
        }
        /* quick inline copy of scroll-animate so it works without rebuilding assets */
        .scroll-animate { opacity: 0; transform: translateY(24px) scale(1); transition: opacity 900ms cubic-bezier(.2,.8,.2,1), transform 900ms cubic-bezier(.2,.8,.2,1); }
        .scroll-animate.active { opacity: 1; transform: translateY(0) scale(1); }
        .scroll-animate svg { opacity: 0; transform: translateY(6px) scale(.98); transition: opacity 700ms ease, transform 700ms ease; }
        .scroll-animate.active svg { opacity: 1; transform: translateY(0) scale(1); }
        .scroll-animate:hover { transform: translateY(0) scale(1.08); }
        @media (prefers-reduced-motion: reduce) { .scroll-animate, .scroll-animate svg, .scroll-animate:hover { transition: none !important; transform: none !important; opacity: 1 !important; } }
    </style>
    <!-- Header -->
    <header class="bg-gradient-to-r from-black to-gray-900 shadow-sm sticky top-0 z-50" style="background: linear-gradient(to right, #000000, #0f0f0f);">
        <nav class="container mx-auto  py-4 bg-gradient-to-r from-black to-gray-900" style="background: linear-gradient(to right, #000000, #0f0f0f);">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <a href="{{ route('home') }}">
                    <x-logo variant="white" size="sm" :show-name="false" />
                </a>

                <!-- Desktop Navigation -->
                <div class="desktop-nav hidden items-center space-x-8 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                    <a href="{{ route('home') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('home') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.home') }}
                    </a>
                    <a href="{{ route('cars.index') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('cars.*') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.cars') }}
                    </a>
                    <a href="{{ route('buy.form') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('buy.*') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.buy') }}
                    </a>
                    <a href="{{ route('sell.form') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('sell.*') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.sell') }}
                    </a>
                    <a href="{{ route('offers.index') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('offers.*') ? 'text-brand-primary font-semibold' : '' }}">
                    {{ app()->getLocale() === 'ar' ? 'الخدمات الجديده' : 'New Services' }}
                    </a>
                    <a href="{{ route('reviews.index') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('reviews.*') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'آراء العملاء' : 'Reviews' }}
                    </a>
                    <a href="{{ route('blog.index') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('blog.*') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}
                    </a>
                    <a href="{{ route('about') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('about') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.about') }}
                    </a>
                    <a href="{{ route('contact') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('contact') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.contact') }}
                    </a>
                    {{-- Installment Calculator link hidden (route still active, page reachable by URL) --}}
                    {{-- <a href="{{ route('installment.calculator') }}" class="text-white hover:text-brand-primary transition {{ request()->routeIs('installment.calculator') ? 'text-brand-primary font-semibold' : '' }}">
                        {{ __('navigation.calculator') }}
                    </a> --}}

                    <!-- Search Icon -->
                    <button @click="searchOpen = true" class="text-white hover:text-brand-primary transition rounded-lg hover:bg-white/10" aria-label="{{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    <!-- Language Switcher -->
                    <div class="flex items-center space-x-2 border-l pl-4 {{ app()->getLocale() === 'ar' ? 'space-x-reverse border-r pr-4 border-l-0 pl-0' : '' }}">
                        <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="px-2 py-1 text-sm rounded {{ app()->getLocale() === 'en' ? 'bg-brand-primary text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            EN
                        </a>
                        <a href="{{ route('lang.switch', ['locale' => 'ar']) }}" class="px-2 py-1 text-sm rounded {{ app()->getLocale() === 'ar' ? 'bg-brand-primary text-white' : 'text-gray-300 hover:bg-gray-700' }}">
                            ع
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu & Search Buttons -->
                <div class="mobile-nav-toggle hidden flex items-center space-x-2 {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                    <button @click="searchOpen = true" class="p-2 rounded-lg text-white hover:bg-white/10" aria-label="{{ app()->getLocale() === 'ar' ? 'بحث' : 'Search' }}">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 rounded-lg text-white hover:bg-white/10">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path x-show="mobileMenuOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div x-show="mobileMenuOpen"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="mobile-menu mt-4 space-y-2 bg-gradient-to-r from-black to-gray-900 p-3 rounded-lg mobile-nav" style="display: none; background: linear-gradient(to right, #000000, #0f0f0f);">
                <a href="{{ route('home') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('home') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.home') }}
                </a>
                <a href="{{ route('cars.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('cars.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.cars') }}
                </a>
                <a href="{{ route('buy.form') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('buy.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.buy') }}
                </a>
                <a href="{{ route('sell.form') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('sell.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.sell') }}
                </a>
                <a href="{{ route('offers.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('offers.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                                        {{ app()->getLocale() === 'ar' ? 'الخدمات الجديده' : 'New Services' }}
                </a>
                <a href="{{ route('reviews.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('reviews.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ app()->getLocale() === 'ar' ? 'آراء العملاء' : 'Reviews' }}
                </a>
                <a href="{{ route('blog.index') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('blog.*') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}
                </a>
                <a href="{{ route('about') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('about') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.about') }}
                </a>
                <a href="{{ route('contact') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('contact') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.contact') }}
                </a>
                {{-- Installment Calculator link hidden (route still active, page reachable by URL) --}}
                {{-- <a href="{{ route('installment.calculator') }}" class="block px-4 py-2 rounded-lg hover:bg-gray-700/50 {{ request()->routeIs('installment.calculator') ? 'bg-brand-primary/10 text-brand-primary' : 'text-white' }}">
                    {{ __('navigation.calculator') }}
                </a> --}}

                <!-- Language Switcher Mobile -->
                <div class="flex items-center space-x-2 px-4 pt-4 border-t {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }}">
                    <a href="{{ route('lang.switch', ['locale' => 'en']) }}" class="flex-1 text-center px-3 py-2 text-sm rounded {{ app()->getLocale() === 'en' ? 'bg-brand-primary text-white' : 'bg-gray-700 text-gray-300' }}">
                        English
                    </a>
                    <a href="{{ route('lang.switch', ['locale' => 'ar']) }}" class="flex-1 text-center px-3 py-2 text-sm rounded {{ app()->getLocale() === 'ar' ? 'bg-brand-primary text-white' : 'bg-gray-700 text-gray-300' }}">
                        العربية
                    </a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Search Modal -->
    <div x-show="searchOpen" 
         x-cloak
         @click.away="searchOpen = false"
         @keydown.escape.window="searchOpen = false"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm"
         style="display: none;">
        <div class="flex items-start justify-center pt-8 md:pt-16 px-0 sm:px-4 pb-0 sm:pb-4 min-h-screen">
            <div @click.stop
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform scale-95"
                 x-transition:enter-end="opacity-100 transform scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform scale-100"
                 x-transition:leave-end="opacity-0 transform scale-95"
                 class="bg-white rounded-none sm:rounded-lg shadow-2xl w-full max-w-2xl max-h-[100vh] sm:max-h-[90vh] md:max-h-[80vh] flex flex-col">
                <!-- Search Input -->
                <div class="p-3 sm:p-4 border-b flex-shrink-0">
                    <div class="flex items-center gap-2 sm:gap-3">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input type="text" 
                               id="search-input"
                               x-model="searchQuery"
                               @input.debounce.300ms="searchQuery && performSearch(searchQuery)"
                               @keydown.enter.prevent="searchQuery && submitSearch(searchQuery)"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'ابحث عن السيارات، المدونات، العروض...' : 'Search for cars, blogs, offers...' }}"
                               class="flex-1 outline-none text-base sm:text-lg min-w-0"
                               autocomplete="off"
                               style="max-width: calc(100vw - 120px);">
                        <button @click="searchOpen = false" class="p-2 hover:bg-gray-100 active:bg-gray-200 rounded-lg transition flex-shrink-0 min-w-[40px] sm:min-w-[44px] min-h-[40px] sm:min-h-[44px] flex items-center justify-center" aria-label="{{ app()->getLocale() === 'ar' ? 'إغلاق' : 'Close' }}">
                            <svg class="w-5 h-5 sm:w-6 sm:h-6 text-gray-700 hover:text-gray-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Search Results -->
                <div class="flex-1 overflow-y-auto p-3 sm:p-4 min-h-0 scrollbar-thin scrollbar-thumb-gray-300 scrollbar-track-gray-100" style="max-height: calc(100vh - 180px);">
                    <style>
                        .scrollbar-thin::-webkit-scrollbar {
                            width: 8px;
                        }
                        .scrollbar-thin::-webkit-scrollbar-track {
                            background: #f3f4f6;
                            border-radius: 4px;
                        }
                        .scrollbar-thin::-webkit-scrollbar-thumb {
                            background: #d1d5db;
                            border-radius: 4px;
                        }
                        .scrollbar-thin::-webkit-scrollbar-thumb:hover {
                            background: #9ca3af;
                        }
                    </style>
                    <template x-if="searchLoading">
                        <div class="text-center py-8">
                            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-brand-primary"></div>
                            <p class="mt-2 text-gray-500">{{ app()->getLocale() === 'ar' ? 'جاري البحث...' : 'Searching...' }}</p>
                        </div>
                    </template>
                    <template x-if="!searchLoading && !searchQuery">
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <p>{{ app()->getLocale() === 'ar' ? 'ابدأ الكتابة للبحث...' : 'Start typing to search...' }}</p>
                        </div>
                    </template>
                    <template x-if="!searchLoading && searchQuery && searchResults && searchResults.total === 0">
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-16 h-16 mx-auto mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <p>{{ app()->getLocale() === 'ar' ? 'لم يتم العثور على نتائج' : 'No results found' }}</p>
                            <p class="text-sm mt-2 text-gray-400" x-text="'&quot;' + searchQuery + '&quot;'"></p>
                        </div>
                    </template>
                    <template x-if="!searchLoading && searchResults && searchResults.total > 0">
                        <div class="space-y-4">
                            <template x-if="searchResults.cars && searchResults.cars.length > 0">
                                <div class="mb-6">
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">{{ app()->getLocale() === 'ar' ? 'السيارات' : 'Cars' }}</h3>
                                    <div class="space-y-2">
                                        <template x-for="car in searchResults.cars" :key="car.id">
                                            <a :href="car.url" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition group">
                                                <img :src="car.image" :alt="car.title" class="w-16 h-16 object-cover rounded">
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-gray-900 group-hover:text-brand-primary transition" x-text="car.title"></h4>
                                                    <p class="text-sm text-brand-primary font-semibold" x-text="formatPrice(car.price)"></p>
                                                </div>
                                                <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-primary transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <template x-if="searchResults.blogs && searchResults.blogs.length > 0">
                                <div class="mb-6">
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">{{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}</h3>
                                    <div class="space-y-2">
                                        <template x-for="blog in searchResults.blogs" :key="blog.id">
                                            <a :href="blog.url" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition group">
                                                <img :src="blog.image" :alt="blog.title" class="w-16 h-16 object-cover rounded">
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-gray-900 group-hover:text-brand-primary transition" x-text="blog.title"></h4>
                                                    <p class="text-sm text-gray-600 line-clamp-2" x-text="blog.excerpt || ''"></p>
                                                </div>
                                                <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-primary transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <template x-if="searchResults.offers && searchResults.offers.length > 0">
                                <div class="mb-6">
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">{{ app()->getLocale() === 'ar' ? 'العروض' : 'Offers' }}</h3>
                                    <div class="space-y-2">
                                        <template x-for="offer in searchResults.offers" :key="offer.id">
                                            <a :href="offer.url" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition group">
                                                <div class="w-16 h-16 bg-brand-primary/10 rounded-lg flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"/>
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-gray-900 group-hover:text-brand-primary transition" x-text="offer.title"></h4>
                                                    <p class="text-sm text-gray-600 line-clamp-2" x-text="offer.description || ''"></p>
                                                </div>
                                                <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-primary transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <template x-if="searchResults.headings && searchResults.headings.length > 0">
                                <div class="mb-6">
                                    <h3 class="text-sm font-semibold text-gray-500 uppercase mb-3">{{ app()->getLocale() === 'ar' ? 'صفحة الرئيسية' : 'Home Page' }}</h3>
                                    <div class="space-y-2">
                                        <template x-for="heading in searchResults.headings" :key="heading.id">
                                            <a :href="heading.url" class="flex items-center gap-3 p-3 rounded-lg hover:bg-gray-100 transition group">
                                                <div class="w-16 h-16 bg-blue-50 rounded-lg flex items-center justify-center">
                                                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                                    </svg>
                                                </div>
                                                <div class="flex-1 min-w-0">
                                                    <h4 class="font-semibold text-gray-900 group-hover:text-brand-primary transition" x-text="heading.title"></h4>
                                                    <p class="text-sm text-gray-600 line-clamp-2" x-text="heading.description || ''"></p>
                                                </div>
                                                <svg class="w-5 h-5 text-gray-400 group-hover:text-brand-primary transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </template>
                </div>

                <!-- View All Results Link -->
                <template x-if="searchResults && searchResults.total > 0">
                    <div class="p-3 sm:p-4 border-t bg-gray-50 flex-shrink-0">
                        <a :href="'{{ route('search') }}?q=' + encodeURIComponent(searchQuery)" class="block text-center text-brand-primary hover:underline font-semibold">
                            {{ app()->getLocale() === 'ar' ? 'عرض جميع النتائج' : 'View All Results' }}
                        </a>
                    </div>
                </template>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-b from-black to-gray-900 text-white mt-16" style="background: linear-gradient(to bottom, #000000, #0f0f0f);">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <a href="{{ route('home') }}" class="inline-block mb-4">
                        <x-logo variant="white" size="sm" :show-name="false" />
                    </a>
                    <p class="text-gray-400">{{ __('pages.footer_description') }}</p>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 scroll-animate">{{ __('navigation.quick_links') }}</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.home') }}</a></li>
                        <li><a href="{{ route('cars.index') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.cars') }}</a></li>
                        <li><a href="{{ route('offers.index') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.offers') }}</a></li>
                        <li><a href="{{ route('blog.index') }}" class="text-gray-400 hover:text-white transition">{{ app()->getLocale() === 'ar' ? 'المدونة' : 'Blog' }}</a></li>
                        <li><a href="{{ route('about') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.about') }}</a></li>
                    </ul>
                </div>

                <!-- Services -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 scroll-animate">{{ __('navigation.services') }}</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('buy.form') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.buy') }}</a></li>
                        <li><a href="{{ route('sell.form') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.sell') }}</a></li>
                        {{-- Installment Calculator link hidden (route still active, page reachable by URL) --}}
                        {{-- <li><a href="{{ route('installment.calculator') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.calculator') }}</a></li> --}}
                        <li><a href="{{ route('map') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.location') }}</a></li>
                    </ul>
                </div>

                <!-- Legal -->
                <div>
                    <h4 class="text-lg font-semibold mb-4 scroll-animate">{{ __('navigation.legal') }}</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('privacy-policy') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.privacy') }}</a></li>
                        <li><a href="{{ route('terms-buy') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.terms_buy') }}</a></li>
                        <li><a href="{{ route('terms-sell') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.terms_sell') }}</a></li>
                        <li><a href="{{ route('contact') }}" class="text-gray-400 hover:text-white transition">{{ __('navigation.contact') }}</a></li>
                    </ul>
                </div>
            </div>

                <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400 space-y-4">
                <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-4 text-sm text-gray-400">
                    @php
                        $contactPhone = \App\Models\Setting::get('contact_phone');
                        $contactEmail = \App\Models\Setting::get('contact_email');
                        $whatsappNumber = \App\Models\Setting::get('whatsapp_number');
                    @endphp
                    @php
                        $hotline = \App\Models\Setting::get('contact_hotline');
                        $locationAr = \App\Models\Setting::get('contact_location_ar');
                        $locationEn = \App\Models\Setting::get('contact_location_en');
                        $fallbackLocation = \App\Models\Setting::get('contact_location');
                        $location = app()->getLocale() === 'ar' ? ($locationAr ?: $fallbackLocation) : ($locationEn ?: $fallbackLocation);
                    @endphp
                    @if($contactPhone || $hotline)
                        <span>
                            @if($hotline)
                                {{-- Show localized label for hotline when available --}}
                                <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'الخط الساخن' : 'Hot line' }}:</span>
                                <a href="tel:{{ $hotline }}" class="text-gray-300 hover:text-white font-semibold">{{ $hotline }}</a>
                                @if($contactPhone && $contactPhone !== $hotline)
                                    <span class="text-gray-500 mx-1">/</span>
                                @endif
                            @endif

                            @if($contactPhone && $contactPhone !== $hotline)
                                {{-- If no hotline shown, label as general phone; otherwise just show the additional number --}}
                                @if(!$hotline)
                                    <span class="font-semibold">{{ __('navigation.phone') }}:</span>
                                @endif
                                <a href="tel:{{ $contactPhone }}" class="text-gray-300 hover:text-white">{{ $contactPhone }}</a>
                            @endif
                        </span>
                    @endif
                    @if($contactEmail)
                        <span>{{ __('navigation.email') }}: <a href="mailto:{{ $contactEmail }}" class="text-gray-300 hover:text-white">{{ $contactEmail }}</a></span>
                    @endif
                    @if($whatsappNumber)
                        <span>{{ __('navigation.whatsapp') }}: <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$whatsappNumber) }}" class="text-gray-300 hover:text-white" target="_blank">{{ $whatsappNumber }}</a></span>
                    @endif
                    @if($location)
                        <span class="block md:inline md:ml-4 text-gray-400">📍 {{ $location }}</span>
                    @endif
                </div>
                <p>&copy; {{ date('Y') }} {{ __('navigation.site_name') }}. {{ __('pages.all_rights_reserved') }}</p>
                <p class="text-sm text-gray-400">Powered by <span class="font-semibold">Viral Network</span></p>
            </div>
        </div>
    </footer>

    @php
        $showWhatsApp = \App\Models\Setting::get('show_whatsapp_button', true);
        $wa = \App\Models\Setting::get('whatsapp_number');
    @endphp
    @if($showWhatsApp && $wa)
        <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$wa) }}" target="_blank" class="whatsapp-btn fixed z-40 bottom-5 {{ app()->getLocale() === 'ar' ? 'left-5' : 'right-5' }} flex items-center justify-center w-14 h-14 rounded-full bg-green-500 hover:bg-green-600 text-white shadow-lg shadow-green-500/30 transition group scroll-animate active" aria-label="WhatsApp">
            <svg class="w-7 h-7 whatsapp-svg" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.62-6.003C.122 5.281 5.4 0 12.061 0c3.181 0 6.167 1.24 8.413 3.488A11.822 11.822 0 0124 11.992c-.003 6.627-5.281 11.905-11.944 11.905a11.95 11.95 0 01-6.003-1.617L.057 24zM6.6 19.36c1.676.995 3.276 1.591 5.392 1.592 5.448.003 9.886-4.429 9.889-9.869.003-5.462-4.415-9.89-9.881-9.893-5.452-.003-9.89 4.422-9.893 9.873a9.82 9.82 0 001.588 5.34l-.999 3.648 3.904-.691zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.767.967-.94 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.149-.173.198-.297.297-.495.099-.198.05-.372-.025-.521-.074-.149-.669-1.611-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.099 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
            <span class="absolute opacity-0 group-hover:opacity-100 -top-10 px-2 py-1 text-xs rounded bg-gray-800 text-white pointer-events-none transition">WhatsApp</span>
        </a>
    @endif

    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}"></script>
    @stack('scripts')


    <!-- Inline global scroll-animate observer (temporary, no build required) -->
    <script>
        (function(){
            if (typeof window === 'undefined') return;
            if (window._inlineScrollAnimateInit) return; window._inlineScrollAnimateInit = true;
            const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            function init(){
                const els = document.querySelectorAll('.scroll-animate');
                if (!els || els.length === 0) return;
                if (prefersReduced) { els.forEach(e => e.classList.add('active')); return; }
                const obs = new IntersectionObserver((entries, o) => { entries.forEach(entry => { if (entry.isIntersecting) { entry.target.classList.add('active'); o.unobserve(entry.target); } }); }, { threshold: 0.12, rootMargin: '0px 0px -80px 0px' });
                els.forEach(el => obs.observe(el));
            }
            if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
        })();
    </script>
</body>
</html>
