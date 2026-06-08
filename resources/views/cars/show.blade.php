@extends('layouts.app')

@section('title', $car->carModel->brand->name . ' ' . $car->carModel->name)

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Car Images Gallery (Standard JS) -->
            <div>
                @if($car->images->count() > 0)
                    <div id="gallery-container">
                        <!-- Main Image -->
                        <div class="main-image-wrapper relative mb-4 overflow-hidden rounded-lg shadow-lg group">
                            <img id="main-gallery-image" src="{{ $imageData->first()['path'] ?? '' }}" alt="{{ $car->image_alt_text }}" title="{{ $car->image_title }}" class="w-full h-64 sm:h-80 md:h-96 object-cover cursor-pointer transition duration-300 ease-out group-hover:scale-105">
                            <div id="gallery-controls" class="absolute inset-0 flex items-center justify-between px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                <button id="gallery-prev" class="bg-black/50 text-white p-2 rounded-full hover:bg-black/70 pointer-events-auto"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                                <button id="gallery-next" class="bg-black/50 text-white p-2 rounded-full hover:bg-black/70 pointer-events-auto"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
                            </div>
                            <div id="gallery-counter" class="absolute top-2 left-1/2 -translate-x-1/2 bg-black/70 text-white px-2 py-1 rounded text-sm">1 / {{ $car->images->count() }}</div>
                        </div>

                        <!-- Thumbnails -->
                        <div id="thumbnail-container" class="flex gap-2 overflow-x-auto md:grid md:grid-cols-4 lg:grid-cols-6 md:gap-2 pb-2 md:pb-0">
                            @foreach($imageData as $image)
                                <img src="{{ $image['path'] }}" alt="{{ $car->image_alt_text }} - Image {{ $loop->iteration }}" title="{{ $car->image_title }}" data-index="{{ $loop->index }}" class="gallery-thumbnail w-20 h-16 md:w-full md:h-20 object-cover rounded cursor-pointer border-2 flex-shrink-0 {{ $loop->first ? 'border-brand-primary' : 'border-transparent hover:border-brand-primary' }}">
                            @endforeach
                        </div>
                    </div>

                    <!-- Modal -->
                    <div id="gallery-modal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0, 0, 0, 0.95); z-index: 9999;">
                        <!-- Flex Container for Centering -->
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <!-- Image -->
                            <img id="modal-image" src="" alt="Full-size image" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                        </div>
                        
                        <!-- Close Button - Top Right -->
                        <button id="modal-close" style="position: absolute; top: 16px; right: 16px; background-color: rgba(255, 255, 255, 0.2); color: white; padding: 12px; border-radius: 9999px; cursor: pointer; border: none; z-index: 10000;">
                            <svg style="width: 24px; height: 24px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        
                        <!-- Previous Button - Left Side -->
                        <button id="modal-prev" style="position: absolute; left: 16px; top: 50%; transform: translateY(-50%); background-color: rgba(255, 255, 255, 0.2); color: white; padding: 16px; border-radius: 9999px; cursor: pointer; border: none; z-index: 10000;">
                            <svg style="width: 32px; height: 32px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </button>
                        
                        <!-- Next Button - Right Side -->
                        <button id="modal-next" style="position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background-color: rgba(255, 255, 255, 0.2); color: white; padding: 16px; border-radius: 9999px; cursor: pointer; border: none; z-index: 10000;">
                            <svg style="width: 32px; height: 32px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </button>
                        
                        <!-- Counter - Top Center -->
                        <div id="modal-counter" style="position: absolute; top: 16px; left: 50%; transform: translateX(-50%); background-color: rgba(0, 0, 0, 0.7); color: white; padding: 4px 12px; border-radius: 4px; font-size: 14px; z-index: 10000;"></div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            const images = @json($imageData->pluck('path'));
                            if (images.length === 0) return;

                            let currentIndex = 0;
                            let touchStartX = 0;

                            const mainImage = document.getElementById('main-gallery-image');
                            const galleryCounter = document.getElementById('gallery-counter');
                            const thumbnails = document.querySelectorAll('.gallery-thumbnail');

                            const modal = document.getElementById('gallery-modal');
                            const modalImage = document.getElementById('modal-image');
                            const modalCounter = document.getElementById('modal-counter');

                            function updateGallery(index) {
                                currentIndex = index;
                                mainImage.src = images[index];
                                galleryCounter.textContent = `${index + 1} / ${images.length}`;
                                
                                thumbnails.forEach((thumb, i) => {
                                    thumb.classList.toggle('border-brand-primary', i === index);
                                    thumb.classList.toggle('border-transparent', i !== index);
                                });
                                
                                // Update modal if it's open
                                if (modal.style.display !== 'none') {
                                    modalImage.src = images[index];
                                    modalCounter.textContent = `${index + 1} / ${images.length}`;
                                }
                            }

                            function showNext() {
                                const nextIndex = (currentIndex + 1) % images.length;
                                updateGallery(nextIndex);
                            }

                            function showPrev() {
                                const prevIndex = (currentIndex - 1 + images.length) % images.length;
                                updateGallery(prevIndex);
                            }

                            function openModal() {
                                modal.style.display = 'block';
                                modalImage.src = images[currentIndex];
                                modalCounter.textContent = `${currentIndex + 1} / ${images.length}`;
                                document.body.style.overflow = 'hidden';
                            }

                            function closeModal() {
                                modal.style.display = 'none';
                                document.body.style.overflow = '';
                            }
                            
                            function handleTouchStart(e) {
                                touchStartX = e.changedTouches[0].screenX;
                            }

                            function handleTouchEnd(e) {
                                const touchEndX = e.changedTouches[0].screenX;
                                const deltaX = touchEndX - touchStartX;
                                if (Math.abs(deltaX) > 50) {
                                    if (deltaX > 0) showPrev();
                                    else showNext();
                                }
                            }

                            // Event Listeners
                            document.getElementById('gallery-next').addEventListener('click', showNext);
                            document.getElementById('gallery-prev').addEventListener('click', showPrev);
                            
                            mainImage.addEventListener('click', openModal);
                            mainImage.addEventListener('touchstart', handleTouchStart, { passive: true });
                            mainImage.addEventListener('touchend', handleTouchEnd, { passive: true });

                            thumbnails.forEach(thumb => {
                                thumb.addEventListener('click', () => updateGallery(parseInt(thumb.dataset.index)));
                            });

                            // Modal Listeners
                            document.getElementById('modal-close').addEventListener('click', closeModal);
                            document.getElementById('modal-next').addEventListener('click', showNext);
                            document.getElementById('modal-prev').addEventListener('click', showPrev);
                            modal.addEventListener('click', (e) => {
                                if (e.target === modal) closeModal();
                            });
                            modalImage.addEventListener('touchstart', handleTouchStart, { passive: true });
                            modalImage.addEventListener('touchend', handleTouchEnd, { passive: true });

                            // Keyboard navigation for modal
                            document.addEventListener('keydown', (e) => {
                                if (modal.style.display === 'none') return;
                                if (e.key === 'ArrowRight') showNext();
                                if (e.key === 'ArrowLeft') showPrev();
                                if (e.key === 'Escape') closeModal();
                            });
                            
                            // Hide controls if only one image
                            if (images.length <= 1) {
                                document.getElementById('gallery-controls').style.display = 'none';
                                document.getElementById('thumbnail-container').style.display = 'none';
                                document.getElementById('modal-prev').style.display = 'none';
                                document.getElementById('modal-next').style.display = 'none';
                            }
                        });
                    </script>
                @else
                    <!-- Placeholder when no images -->
                    <div class="bg-gray-200 h-96 flex flex-col items-center justify-center rounded-lg">
                        <svg class="w-24 h-24 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                <p class="text-gray-500 font-semibold">{{ app()->getLocale() === 'ar' ? 'لا توجد صور متاحة' : 'No images available' }}</p>
                    </div>
                @endif
            </div>

            <!-- Car Details -->
            <div>
                <h1 class="text-3xl font-bold mb-4">
                    {{ $car->carModel->brand->name }} {{ $car->carModel->name }}
                </h1>

                @if($car->status != 'available')
                    <span class="inline-block px-3 py-1 text-sm font-bold rounded mb-4
                        {{ $car->status == 'hot' ? 'bg-red-500 text-white' : '' }}
                        {{ $car->status == 'new' ? 'bg-green-500 text-white' : '' }}
                        {{ $car->status == 'sold' ? 'bg-gray-500 text-white' : '' }}">
                        {{ strtoupper($car->status) }}
                    </span>
                @endif

                <p class="text-4xl font-bold text-brand-primary mb-6">
                    @price($car->price)
                </p>

                <div class="space-y-3 mb-6">
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'الفئة' : 'Trim:' }}</span>
                        <span>{{ $car->trim }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year:' }}</span>
                        <span>{{ $car->year }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'الممشى' : 'Mileage:' }}</span>
                        <span>{{ number_format($car->mileage) }} km</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'نوع الوقود' : 'Fuel Type:' }}</span>
                        <span>{{ ucfirst($car->fuel_type) }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'ناقل الحركة' : 'Transmission:' }}</span>
                        <span>{{ ucfirst($car->transmission) }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'اللون' : 'Color:' }}</span>
                        <span>{{ ucfirst($car->color) }}</span>
                    </div>
                    <div class="flex justify-between border-b pb-2">
                        <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Condition:' }}</span>
                        <span>{{ ucfirst($car->condition) }}</span>
                    </div>
                </div>

                {{-- Installment Calculator Widget hidden (route still active, page reachable by URL) --}}
                {{-- <div class="bg-gray-100 p-4 rounded-lg mb-6">
                    <h3 class="font-bold text-lg mb-3">{{ app()->getLocale() === 'ar' ? 'حساب القسط' : 'Calculate Installment' }}</h3>
                    <a href="{{ route('installment.calculator') }}?car_price={{ $car->price }}"
                       class="block w-full text-center bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                        {{ app()->getLocale() === 'ar' ? 'افتح الحاسبة' : 'Open Calculator' }}
                    </a>
                </div> --}}

                <!-- Contact Buttons -->
                @php
                    $defaultPhone = '+201149055355';
                    $waNumber = \App\Models\Setting::get('whatsapp_number', $defaultPhone);
                    $contactPhone = \App\Models\Setting::get('contact_phone', $defaultPhone);
                    // استخدام الرقم الافتراضي إذا كان فارغاً
                    if (empty($contactPhone)) {
                        $contactPhone = $defaultPhone;
                    }
                    $waText = app()->getLocale() === 'ar'
                        ? 'مهتم بـ ' . $car->carModel->brand->name . ' ' . $car->carModel->name . ' (' . $car->year . ')'
                        : "I'm interested in {$car->carModel->brand->name} {$car->carModel->name} ({$car->year})";
                    $waNumberClean = preg_replace('/[^0-9]/', '', $waNumber);
                    $phoneNumberClean = preg_replace('/[^0-9+]/', '', $contactPhone);
                @endphp
                <div class="space-y-3">
                    @if(!empty($waNumber))
                        <a href="https://wa.me/{{ $waNumberClean }}?text={{ urlencode($waText) }}"
                           target="_blank"
                           class="block w-full text-center bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 transition">
                            {{ app()->getLocale() === 'ar' ? 'واتساب' : 'WhatsApp' }}
                        </a>
                    @endif
                    @if(!empty($contactPhone) && !empty($phoneNumberClean))
                        <a href="tel:{{ $phoneNumberClean }}"
                           class="block w-full text-center bg-brand-primary text-white px-6 py-3 rounded hover:bg-brand-primary/90 shadow-brand-glow transition">
                            {{ app()->getLocale() === 'ar' ? 'اتصل الآن' : 'Call Now' }}
                        </a>
                    @endif
                    <a href="{{ route('buy.form') }}"
                       class="block w-full text-center bg-gray-600 text-white px-6 py-3 rounded hover:bg-gray-700">
                        {{ app()->getLocale() === 'ar' ? 'إرسال طلب شراء' : 'Submit Buy Request' }}
                    </a>
                </div>
            </div>
        </div>

        <!-- Similar Cars Section -->
        @if($similarCars->count() > 0)
            <div class="mt-12">
                <h2 class="text-2xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'سيارات مشابهة' : 'Similar Cars' }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($similarCars as $similarCar)
                        <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-md hover:shadow-lg transition scroll-animate">
                            <a href="{{ route('cars.show', $similarCar) }}">
                                @if($similarCar->images->count() > 0)
                                    <img src="{{ asset('storage/' . $similarCar->images->first()->path) }}" alt="{{ $similarCar->carModel->brand->name }} {{ $similarCar->carModel->name }}" class="w-full h-48 object-cover">
                                @else
                                    <div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                    </div>
                                @endif
                            </a>
                            <div class="p-4">
                                <h3 class="font-bold text-lg mb-2">
                                    <a href="{{ route('cars.show', $similarCar) }}" class="hover:text-brand-primary">
                                        {{ $similarCar->carModel->brand->name }} {{ $similarCar->carModel->name }}
                                    </a>
                                </h3>
                                <p class="text-brand-primary font-semibold text-xl mb-2">@price($similarCar->price)</p>
                                <div class="text-sm text-gray-600 space-y-1">
                                    <p>{{ $similarCar->year }} • {{ number_format($similarCar->mileage) }} km</p>
                                    <p>{{ ucfirst($similarCar->fuel_type) }} • {{ ucfirst($similarCar->transmission) }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <div class="mt-8">
            <a href="{{ route('cars.index') }}" class="text-brand-primary hover:underline">
                {{ app()->getLocale() === 'ar' ? 'العودة إلى السيارات →' : '← Back to Cars' }}
            </a>
        </div>
    </div>

@endsection
