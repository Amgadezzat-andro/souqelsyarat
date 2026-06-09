@extends('layouts.app')

@section('title', __('navigation.site_name') . ' - ' . __('navigation.home'))

    @section('content')
    @php
        $hotline = \App\Models\Setting::get('contact_hotline');
    @endphp
    <!-- Banner Slider -->
    @if(($sliderBanners ?? collect())->count())
    <section class="relative w-full overflow-hidden banner-section pb-4">
        <!-- Hotline Display -->
        <div class="hotline-position z-20 scroll-animate attention bg-black/50 text-white px-4 py-2 rounded-lg">
            {{ app()->getLocale() === 'ar' ? 'خط الساخن: 17508' : 'Hot line: 17508' }}
        </div>
        <div id="bannerSlider" class="relative w-full h-full">
            @foreach($sliderBanners as $i => $banner)
                <div class="banner-slide {{ $i === 0 ? 'active' : '' }} absolute inset-0">
                        @if($banner->video)
                            <video {{ $i === 0 ? 'autoplay' : '' }} muted loop playsinline preload="{{ $i === 0 ? 'auto' : 'metadata' }}"
                                   class="relative z-0 w-full h-full object-cover" @if($banner->desktop_image) poster="{{ $banner->desktop_image_url }}" @endif>
                                <source src="{{ $banner->video_url }}" type="video/mp4">
                                <p>Your browser does not support the video tag.</p>
                            </video>
                        @else
                            <picture>
                                <source media="(max-width: 768px)" srcset="{{ $banner->mobile_image_url }}">
                                <img src="{{ $banner->desktop_image_url }}" alt="{{ $banner->localized_title }}"
                                     class="w-full h-full object-cover" width="1920" height="800" loading="{{ $i === 0 ? 'eager' : 'lazy' }}">
                            </picture>
                        @endif

                        @if($banner->localized_button_text)
                            <div style="position:absolute; bottom:3.5rem; left:50%; transform:translateX(-50%); z-index:30; display:flex; justify-content:center; width:100%; padding:0 1rem;">
                                <a href="{{ $banner->link_url ?: '#' }}" class="inline-flex items-center gap-2 px-5 py-3 rounded-lg font-semibold shadow-md transition" style="background: linear-gradient(90deg,#E26A18,#FFB075); color:#fff;">
                                    {{ $banner->localized_button_text }}
                                    <svg style="width:1.25rem; height:1.25rem; {{ app()->getLocale() === 'ar' ? 'transform:rotate(180deg);' : '' }}" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                </a>
                            </div>
                        @endif
                </div>
            @endforeach
        </div>
        @if($sliderBanners->count() > 1)
            <!-- Navigation -->
            <button class="slider-prev absolute left-4 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70 transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>
            <button class="slider-next absolute right-4 top-1/2 transform -translate-y-1/2 bg-black/50 text-white p-2 rounded-full hover:bg-black/70 transition z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
            <!-- Dots -->
            <div class="absolute bottom-4 left-1/2 transform -translate-x-1/2 flex space-x-2 z-10">
                @foreach($sliderBanners as $i => $banner)
                    <div class="slider-dot w-3 h-3 {{ $i === 0 ? 'bg-white' : 'bg-white/50' }} rounded-full cursor-pointer"></div>
                @endforeach
            </div>
        @endif
    </section>
    @endif
       <!-- Why Choose Us Section -->


    <!-- Selector Hero (full width split, image backgrounds) -->
    @if(($underBanners ?? collect())->count())
    <section class="py-0">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-0">
            {{-- Admin-managed under-slider banners (New / Used split) --}}
            @foreach($underBanners as $banner)
                <a href="{{ $banner->link_url ?: '#' }}" class="relative block w-full group hero-animate" style="min-height: calc(100vh - 120px);">
                    <div class="absolute inset-0 hero-bg" style="background-image: url('{{ $banner->desktop_image_url }}'); background-position: 50%;"></div>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/40 to-transparent"></div>
                    <div class="relative h-full flex items-end p-6 sm:p-8 lg:p-12 text-white">
                        <div class="max-w-xl">
                            <h3 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-2 scroll-animate">{{ $banner->localized_title }}</h3>
                            @if($banner->localized_description)
                                <p class="text-white/90 mb-5 md:text-lg">{{ $banner->localized_description }}</p>
                            @endif
                            @if($banner->localized_button_text)
                                <span class="inline-flex items-center gap-2 hero-cta px-5 py-3 rounded-lg font-semibold shadow-md transition scroll-animate" style="background: linear-gradient(90deg,#E26A18,#FFB075); color: #fff;">
                                    {{ $banner->localized_button_text }}
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                                </span>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
    @endif

 

    <!-- Featured Cars -->
    @if(isset($featuredCars) && $featuredCars->count())
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold ">
                    <span id="typing-featured" class="typing"></span>
                </h2>
                <a href="{{ route('cars.index') }}" class="text-sm font-medium text-brand-primary hover:underline">{{ __('home.view_all_cars') }}</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($featuredCars as $car)
                    <a href="{{ route('cars.show', $car) }}" class="group scroll-animate bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
                        <div class="relative aspect-video bg-gray-100 overflow-hidden">
                            @if($car->main_image)
                                <img src="{{ asset('storage/' . $car->main_image) }}" alt="{{ $car->image_alt_text }}" title="{{ $car->image_title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" width="640" height="360">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Image</div>
                            @endif
                            @if(in_array($car->status,['hot','new']))
                                <span class="absolute top-2 left-2 px-2 py-1 text-xs font-semibold rounded bg-amber-500 text-white capitalize">{{ $car->status }}</span>
                            @endif
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <h3 class="font-semibold text-lg mb-1 line-clamp-1">{{ $car->carModel->brand->name }} {{ $car->carModel->name }} {{ $car->trim }}</h3>
                            <p class="text-sm text-gray-500 mb-3 flex items-center gap-2">
                                <span>{{ $car->year }}</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span>{{ number_format($car->mileage) }} km</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span>{{ $car->fuel_type }}</span>
                            </p>
                            <div class="mt-auto flex items-center justify-between">
                                <span class="text-brand-primary font-bold text-lg">@price($car->price)</span>
                                <span class="text-xs text-gray-400">{{ $car->condition == 'new' ? __('home.badge_new') : __('home.badge_used') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <!-- Latest Offers -->
    @if(isset($latestOffers) && $latestOffers->count())
    <section class="py-14">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold ">
                    <span id="typing-offers" class="typing"></span>
                </h2>
                <a href="{{ route('offers.index') }}" class="text-sm font-medium text-brand-primary hover:underline">{{ __('home.view_all_offers') }}</a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition scroll-animate">
                    <h3 class="font-bold text-lg mb-3 text-center">{{ app()->getLocale() === 'ar' ? 'ضمان لمدة سنه علي العربيات المستعملة' : 'Warranty for one year on used cars' }}</h3>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition scroll-animate">
                    <h3 class="font-bold text-lg mb-3 text-center">{{ app()->getLocale() === 'ar' ? 'اول صيانة مجانا و خصم ٢٠٪ علي الصيانات الاخري' : 'First maintenance free and 20% discount on other maintenances' }}</h3>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition scroll-animate">
                    <h3 class="font-bold text-lg mb-3 text-center">{{ app()->getLocale() === 'ar' ? 'بنقدر نوفرلك العربية اللي محتاجها حتي لو مش عندنا' : 'We can provide you with the car you need even if we don\'t have it' }}</h3>
                </div>
                <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-md hover:shadow-lg transition scroll-animate">
                    <h3 class="font-bold text-lg mb-3 text-center">{{ app()->getLocale() === 'ar' ? '٧ ايام استبدال  العربية المستعملة' : '7 days  exchange for used cars' }}</h3>
                </div>
            </div>
            

        </div>
    </section>
    @endif

    <!-- Latest Cars -->
    @if(isset($latestCars) && $latestCars->count())
    <section class="py-16 bg-gradient-to-b from-white to-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between mb-8">
                <h2 class="text-3xl font-bold ">
                    <span id="typing-latest" class="typing"></span>
                </h2>
                <a href="{{ route('cars.index') }}" class="text-sm font-medium text-brand-primary hover:underline">{{ __('home.view_all_cars') }}</a>
            </div>
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach($latestCars as $car)
                    <a href="{{ route('cars.show', $car) }}" class="group scroll-animate bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">
                        <div class="relative aspect-video bg-gray-100 overflow-hidden">
                            @if($car->main_image)
                                <img src="{{ asset('storage/' . $car->main_image) }}" alt="{{ $car->image_alt_text }}" title="{{ $car->image_title }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" width="640" height="360">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">No Image</div>
                            @endif
                        </div>
                        <div class="p-4 flex-1 flex flex-col">
                            <h3 class="font-semibold text-base mb-1 line-clamp-1">{{ $car->carModel->brand->name }} {{ $car->carModel->name }} {{ $car->trim }}</h3>
                            <p class="text-xs text-gray-500 mb-2 flex items-center gap-2">
                                <span>{{ $car->year }}</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span>{{ number_format($car->mileage) }} km</span>
                                <span class="w-1 h-1 rounded-full bg-gray-300"></span>
                                <span>{{ $car->fuel_type }}</span>
                            </p>
                            <div class="mt-auto flex items-center justify-between">
                                <span class="text-brand-primary font-bold text-base">@price($car->price)</span>
                                <span class="text-[10px] uppercase tracking-wide text-gray-400">{{ $car->condition == 'new' ? __('home.badge_new') : __('home.badge_used') }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif
    <section class="py-16 why-choose-us">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-start mb-12 ">
                <span id="typing-why" class="typing"></span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center scroll-animate">
                    <div class="bg-brand-primary/10 w-20 h-20  rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('home.quality_guarantee') }}</h3>
                    <p class="text-gray-600">{{ __('home.quality_desc') }}</p>
                </div>

                <div class="text-center scroll-animate">
                    <div class="bg-green-100 w-20 h-20  rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('home.best_prices') }}</h3>
                    <p class="text-gray-600">{{ __('home.best_prices_desc') }}</p>
                </div>

                <div class="text-center scroll-animate">
                    <div class="bg-yellow-100 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('home.easy_financing') }}</h3>
                    <p class="text-gray-600">{{ __('home.easy_financing_desc') }}</p>
                </div>

                <div class="text-center scroll-animate">
                    <div class="bg-purple-100 w-20 h-20  rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold mb-2">{{ __('home.after_sales') }}</h3>
                    <p class="text-gray-600">{{ __('home.after_sales_desc') }}</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-start mb-12 ">
                <span id="typing-stats" class="typing"></span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-brand-primary counter" data-target="300">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            مبيعات
                        @else
                            Sales
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-green-600 counter" data-target="250">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            مشتريات
                        @else
                            Purchases
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-blue-600 counter" data-target="25000">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            عميل زرونا خلال السنة
                        @else
                            Customers visited during the year
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-purple-600">2025</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            السنة
                        @else
                            Year
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Dual CTA Section -->
    <section class="py-20 text-white relative overflow-hidden" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #121212 100%);">
        <div class="absolute inset-0 opacity-5 bg-gradient-to-b from-black/20 via-transparent to-transparent" aria-hidden="true"></div>
        <div class="container mx-auto px-4 relative">
            <div class="grid gap-10 lg:grid-cols-2">
                <div class="bg-gray-800/60 border border-white/5 rounded-2xl p-10 backdrop-blur shadow-xl" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #121212 100%);">
                    <h3 class="text-3xl font-bold mb-4 flex items-center gap-3 scroll-animate"><span class="w-10 h-10 rounded-full bg-brand-primary/20 flex items-center justify-center"><span class="text-brand-primary font-bold">1</span></span>{{ __('navigation.buy_car') }}</h3>
                    <p class="text-gray-300 mb-8 text-sm md:text-base">{{ __('home.featured_cars') }}</p>
                    <a href="{{ route('buy.form') }}" class="inline-flex items-center gap-2 scroll-animate bg-brand-primary text-white px-6 py-3 rounded-lg font-medium hover:bg-brand-primary/90 shadow-brand-glow">
                        <span>{{ __('navigation.buy_car') }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                </div>
                <div class="border border-white/5 rounded-2xl p-10 backdrop-blur shadow-xl" tyle="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #121212 100%);">
                    <h3 class="text-3xl font-bold mb-4 flex items-center gap-3 scroll-animate"><span class="w-10 h-10 rounded-full bg-green-500/20 flex items-center justify-center"><span class="text-green-400 font-bold">2</span></span>{{ __('navigation.sell_car') }}</h3>
                    <p class="text-gray-300 mb-8 text-sm md:text-base">{{ __('home.best_prices_desc') }}</p>
                    <a href="{{ route('sell.form') }}" class="inline-flex scroll-animate items-center gap-2 bg-green-600 text-white px-6 py-3 rounded-lg font-medium hover:bg-green-700">
                        <span>{{ __('navigation.sell_car') }}</span>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('scripts')
<script>
const texts = {
    why: '{{ __('home.why_choose_us') }}',
    featured: '{{ __('home.featured_cars') }}',
    offers: '{{ app()->getLocale() === 'ar' ? 'الخدمات الجديده' : 'New Services' }}',
    latest: '{{ __('home.latest_cars') }}',
    stats: '{{ app()->getLocale() === 'ar' ? 'إحصائياتنا في 2025' : 'Our Statistics in 2025' }}'
};
</script>
<style>
.hotline-position {
    position: absolute;
    bottom: 1rem;
}

/* Arabic version - right side */
html[lang="ar"] .hotline-position {
    right: 1rem;
}

/* English version - left side */
/* html[lang="en"] .hotline-position {
    left: 1rem;
} */

/* Default fallback */
.hotline-position {
    right: 1rem;
}

.attention {
    animation: pulse 1.5s ease-in-out infinite;
    z-index: 25;
}

@keyframes pulse {
    0%, 100% {
        opacity: 1;
        transform: scale(1);
    }
    50% {
        opacity: 0.6;
        transform: scale(1.05);
    }
}
 <style>
        .attention {
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
                color: #fff; /* default */
            }
            50% {
                opacity: 0.6;
                transform: scale(1.05);
                color: #ff6600; /* highlight color */
            }
        }
    </style>
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const slider = document.getElementById('bannerSlider');
    if (slider) {
        const slides = slider.querySelectorAll('.banner-slide');
        const dots = document.querySelectorAll('.slider-dot');
        const prevBtn = document.querySelector('.slider-prev');
        const nextBtn = document.querySelector('.slider-next');
        
        let currentSlide = 0;
        let slideInterval;

        function showSlide(index) {
            slides.forEach((slide, i) => {
                slide.classList.remove('active');
                slide.style.display = 'none';
                // Pause videos in hidden slides
                const video = slide.querySelector('video');
                if (video) {
                    video.pause();
                }
            });
            slides[index].classList.add('active');
            slides[index].style.display = 'block';
            // Play video in active slide
            const activeVideo = slides[index].querySelector('video');
            if (activeVideo) {
                activeVideo.play().catch(e => console.log('Video autoplay failed:', e));
            }
            dots.forEach((dot, i) => {
                dot.classList.toggle('bg-white', i === index);
                dot.classList.toggle('bg-white/50', i !== index);
            });
            currentSlide = index;
        }

        function nextSlide() {
            const next = (currentSlide + 1) % slides.length;
            showSlide(next);
        }

        function prevSlide() {
            const prev = (currentSlide - 1 + slides.length) % slides.length;
            showSlide(prev);
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 5000);
        }

        function stopAutoSlide() {
            clearInterval(slideInterval);
        }

        if (slides.length > 0) {
            // Initialize videos
            slides.forEach((slide, index) => {
                const video = slide.querySelector('video');
                if (video) {
                    video.addEventListener('loadeddata', () => {
                        console.log(`Video ${index + 1} loaded successfully`);
                    });
                    video.addEventListener('error', (e) => {
                        console.error(`Video ${index + 1} failed to load:`, e);
                    });
                }
            });
            
            showSlide(0);
            if (slides.length > 1) {
                startAutoSlide();
            }
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', () => {
                stopAutoSlide();
                nextSlide();
                startAutoSlide();
            });
        }

        if (prevBtn) {
            prevBtn.addEventListener('click', () => {
                stopAutoSlide();
                prevSlide();
                startAutoSlide();
            });
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                stopAutoSlide();
                showSlide(index);
                startAutoSlide();
            });
        });

        slider.addEventListener('mouseenter', stopAutoSlide);
        slider.addEventListener('mouseleave', startAutoSlide);

        let startX = 0;
        let endX = 0;
        slider.addEventListener('touchstart', (e) => {
            startX = e.touches[0].clientX;
            stopAutoSlide();
        });
        slider.addEventListener('touchend', (e) => {
            endX = e.changedTouches[0].clientX;
            const diffX = startX - endX;
            if (Math.abs(diffX) > 50) {
                if (diffX > 0) nextSlide();
                else prevSlide();
            }
            startAutoSlide();
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                stopAutoSlide();
                prevSlide();
                startAutoSlide();
            } else if (e.key === 'ArrowRight') {
                stopAutoSlide();
                nextSlide();
                startAutoSlide();
            }
        });
    }

    // Reveal on scroll for promo cards and hero panels
    const revealEls = document.querySelectorAll('.reveal, .hero-animate');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('reveal-in');
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });
        revealEls.forEach(el => {
            el.classList.add('opacity-0','translate-y-4');
            io.observe(el);
        });
    }

    // Scroll-animate observer for titles and important headings
    if ('IntersectionObserver' in window) {
        const scrollAnimateObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    // optionally unobserve to animate only once
                    scrollAnimateObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -100px 0px'
        });

        // Initialize scroll-animate elements with hidden state and observe
        const scrollAnimateSections = document.querySelectorAll('.scroll-animate');
        scrollAnimateSections.forEach(section => {
            section.classList.add('opacity-0');
            scrollAnimateObserver.observe(section);
        });
    }

    // Counter animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // The lower the slower

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;

            // Lower inc to slow and higher to slow
            const inc = target / speed;

            // Check if target is reached
            if (count < target) {
                // Add inc to count and output in counter
                counter.innerText = Math.ceil(count + inc);
                // Call function every ms
                setTimeout(updateCount, 1);
            } else {
                counter.innerText = target;
            }
        };

        // Observer to trigger when in view
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCount();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            observer.observe(counter);
        } else {
            updateCount();
        }
    });

    // Typewriter function
    function typeText(id, text, speed = 80) {
        let i = 0;
        const el = document.getElementById(id);
        if (!el) return;
        console.log(`Starting to type: '${text}'`);
        function type() {
            if (i < text.length) {
                el.textContent += text.charAt(i);
                console.log(`Typing character: '${text.charAt(i)}' at index ${i}, current text: '${el.textContent}'`);
                i++;
                setTimeout(type, speed);
            } else {
                console.log(`Finished typing: '${text}'`);
            }
        }
        type();
    }

    // Call for each
    typeText('typing-why', texts.why);
    typeText('typing-featured', texts.featured);
    typeText('typing-offers', texts.offers);
    typeText('typing-latest', texts.latest);
    typeText('typing-stats', texts.stats);

});
</script>

<style>
.text-shine {
    position: relative;
    display: inline-block;
    background: linear-gradient(100deg, #ffffff 0%, #cfcfcf 45%, #000000 100%);
    background-size: 200% auto;
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    animation: shine 3s linear forwards infinite;
}

@keyframes shine {
    0% { background-position: -100% 0; }
    100% { background-position:  100%; }
}

.scroll-animate {
    opacity: 0;
    transform: translateY(50px);
    transition: opacity 1.2s ease-out, transform 1.2s ease-out;
}

.scroll-animate.active {
    opacity: 1;
    /* include scale(1) so hover can combine translate + scale instead of replacing transform entirely */
    transform: translateY(0) scale(1);
}

/* Extra micro-animation for SVGs inside scroll-animate elements */
.scroll-animate svg {
    opacity: 0;
    transform: translateY(8px) scale(.96);
    transition: opacity 1s ease-out, transform 1s ease-out;
}
.scroll-animate.active svg {
    opacity: 1;
    transform: translateY(0) scale(1);
}

/* Specialized animation for Why Choose Us section: rotate on scroll, scale only on hover */
.why-choose-us .scroll-animate {
    opacity: 0;
    transform: translateY(20px) rotate(360deg) scale(1);
    transition: opacity 1.6s ease-out, transform 1.6s ease-out;
}
.why-choose-us .scroll-animate.active {
    opacity: 1;
    /* Only rotate on scroll activation; avoid scaling here so hover handles scale */
    transform: translateY(0) rotate(360deg) scale(1);
}
.why-choose-us .scroll-animate svg {
    transform: rotate(0) scale(1);
    transition: transform 1.6s cubic-bezier(.2,.8,.2,1);
}
.why-choose-us .scroll-animate.active svg {
    transform: rotate(360deg) scale(1);
}

/* On hover only: scale the SVG up to 1.5 (preserve rotation) */
.why-choose-us .scroll-animate:hover svg {
    transform: rotate(0) scale(1.5);
    transition: transform 900ms cubic-bezier(.2,.8,.2,1);
}

/* Hover: rotate the SVG slightly and scale the parent anchor/span smoothly */
/* Narrow generic selector so scroll-animate has its own hover handling */
.inline-flex:hover, a:hover {
    transform: translateZ(0);
    transition: transform 250ms cubic-bezier(.2,.8,.2,1);
}

/* Specific hover for scroll-animate elements: preserve translateY and add modest scale
   (avoid using a huge scale(2) which conflicts with translate and layout). */
.scroll-animate:hover{
    transform: translateY(0) scale(1.15);
    transition: transform 300ms cubic-bezier(.2,.8,.2,1);
}

.inline-flex:hover svg, .scroll-animate:hover svg, a:hover svg {
        transform-origin: center center;
        transform: rotate(180deg) scale(1.02);
        transition: transform 450ms cubic-bezier(.2,.8,.2,1);
}

/* Make sure small interactive icons keep layout stable */
.inline-flex, .scroll-animate, a { will-change: transform; }

@media (prefers-reduced-motion: reduce) {
    .inline-flex:hover, .scroll-animate:hover, a:hover, .inline-flex:hover svg, .scroll-animate:hover svg, a:hover svg {
        transition: none !important;
        transform: none !important;
    }
}

.banner-slide {
    display: none;
    position: absolute; /* ensure slides sit on top of each other inside the slider container */
    inset: 0;
}

.banner-slide.active {
    display: block;
}

/* Ensure images and videos inside slides fill the container and don't create extra layout height */
.banner-slide img,
.banner-slide video {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.banner-slide video {
    background-color: #000;
    object-fit: unset !important;  
}

.slider-dot {
    transition: all 0.3s ease;
    cursor: pointer;
}

.slider-dot:hover {
    background-color: rgba(255, 255, 255, 0.8) !important;
}

.slider-prev, .slider-next {
    transition: all 0.3s ease;
}

.slider-prev:hover, .slider-next:hover {
    transform: translateY(-50%) scale(1.1);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .slider-prev, .slider-next {
        display: none; /* Hide arrows on mobile */
    }

    /* Make banner shorter on small screens */
    .banner-section {
        height: 40vh !important;
        margin-bottom: 1rem;
    }
}

/* Default banner height */
.banner-section {
    height: 100vh;
}

/* Reveal helpers */
.reveal { transition: all 0.5s ease; }
.reveal.reveal-in { opacity: 1 !important; transform: translateY(0) !important; }

/* Hero animations */
.hero-animate { transition: transform .7s ease, opacity .7s ease; }
.hero-animate.reveal-in { opacity: 1 !important; transform: translateY(0) !important; }
.hero-animate { opacity: 0; transform: translateY(12px); }
.hero-bg { transition: transform 10s ease; background-size: cover; }
.group:hover .hero-bg { transform: scale(1.06); }

@media (min-width: 1200px) {
    .hero-bg {
        background-size: 100% 140%;
    }
}

/* Hero CTA (NEW / USED) */
.hero-cta { color: #fff; }
.group:hover .hero-cta { filter: brightness(0.95); }

@media (prefers-reduced-motion: reduce) {
  .hero-animate, .hero-bg, .reveal { transition: none !important; }
}
</style>

<style>
.typing {
    /* border-right: 2px solid #000; */
    padding-right: 4px;
    animation: blink 0.8s infinite;
}

@keyframes blink {
    50% { border-color: transparent; }
}
</style>
@endpush
