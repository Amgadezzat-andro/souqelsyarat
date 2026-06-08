@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'كتالوج السيارات' : 'Cars Catalog')

@section('content')
    <div class="container mx-auto px-4 py-8">
                <h1 class="text-3xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'كتالوج السيارات' : 'Cars Catalog' }}</h1>

        @php
            $counterFile = storage_path('app/visitor_count.txt');
            if (!file_exists($counterFile)) {@file_put_contents($counterFile, '0');}
            $visits = intval(@file_get_contents($counterFile));
            if (!session()->has('visitor_counted')) {
                $visits++;
                @file_put_contents($counterFile, (string)$visits);
                session(['visitor_counted' => true]);
            }
            $waNumber = \App\Models\Setting::get('whatsapp_number');
        @endphp

        <div class="mb-6 text-sm text-gray-500">
            {{ app()->getLocale() === 'ar' ? 'عدد زوار الموقع:' : 'Visitor count:' }}
            <span class="font-semibold">{{ $visits }}</span>
        </div>
            <style>
        @if(app()->getLocale() === 'ar')
        select {
            background-position: left 0.5rem center;
            background-repeat: no-repeat;
            padding-left: 2.25rem;
        }
        @endif
    </style>

        <!-- Filters -->
        <div class="mb-6 p-4 bg-gray-100 rounded">
            <form method="GET" action="{{ route('cars.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block mb-2">{{ app()->getLocale() === 'ar' ? 'الماركة' : 'Brand' }}</label>
                    <select name="brand" class="w-full p-2 border rounded">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'كل الماركات' : 'All Brands' }}</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}" {{ request('brand') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Condition' }}</label>
                    <select name="condition" class="w-full p-2 border rounded">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'الكل' : 'All' }}</option>
                        <option value="new" {{ request('condition') == 'new' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'جديدة' : 'New' }}</option>
                        <option value="used" {{ request('condition') == 'used' ? 'selected' : '' }}>{{ app()->getLocale() === 'ar' ? 'مستعملة' : 'Used' }}</option>
                    </select>
                </div>

                <div>
                    <label class="block mb-2">{{ app()->getLocale() === 'ar' ? 'أقل سعر' : 'Min Price' }}</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}"
                           class="w-full p-2 border rounded" placeholder="{{ app()->getLocale() === 'ar' ? 'أقل سعر' : 'Min Price' }}">
                </div>

                <div>
                    <label class="block mb-2">{{ app()->getLocale() === 'ar' ? 'أعلى سعر' : 'Max Price' }}</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}"
                           class="w-full p-2 border rounded" placeholder="{{ app()->getLocale() === 'ar' ? 'أعلى سعر' : 'Max Price' }}">
                </div>

                <div class="md:col-span-4 scroll-animate">
                    <button type="submit" class="bg-brand-primary text-white px-6 py-2 rounded hover:bg-brand-primary/90 shadow-brand-glow">
                        {{ app()->getLocale() === 'ar' ? 'تطبيق الفلاتر' : 'Apply Filters' }}
                    </button>
                    <a href="{{ route('cars.index') }}" class="ml-2 bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600 inline-block">
                        {{ app()->getLocale() === 'ar' ? 'مسح الفلاتر' : 'Clear Filters' }}
                    </a>
                </div>
            </form>
        </div>

        <!-- Sort by Price -->
        <div class="mb-6 flex items-center justify-between flex-wrap gap-4">
            <div class="flex items-center gap-3">
                <label class="font-semibold text-gray-700">{{ app()->getLocale() === 'ar' ? 'ترتيب حسب السعر:' : 'Sort by Price:' }}</label>
                <form method="GET" action="{{ route('cars.index') }}" class="inline-flex items-center gap-2">
                    <!-- Preserve existing filters -->
                    @if(request('brand'))
                        <input type="hidden" name="brand" value="{{ request('brand') }}">
                    @endif
                    @if(request('condition'))
                        <input type="hidden" name="condition" value="{{ request('condition') }}">
                    @endif
                    @if(request('min_price'))
                        <input type="hidden" name="min_price" value="{{ request('min_price') }}">
                    @endif
                    @if(request('max_price'))
                        <input type="hidden" name="max_price" value="{{ request('max_price') }}">
                    @endif
                    
                    <select name="sort_by" onchange="this.form.submit()" class="p-2 border rounded bg-white focus:outline-none focus:ring-2 focus:ring-brand-primary focus:border-transparent">
                        <option value="">{{ app()->getLocale() === 'ar' ? 'الافتراضي' : 'Default' }}</option>
                        <option value="low_to_high" {{ request('sort_by') == 'low_to_high' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'من الأقل للأعلى' : 'Low to High' }}
                        </option>
                        <option value="high_to_low" {{ request('sort_by') == 'high_to_low' ? 'selected' : '' }}>
                            {{ app()->getLocale() === 'ar' ? 'من الأعلى للأقل' : 'High to Low' }}
                        </option>
                    </select>
                </form>
            </div>
            <div class="text-sm text-gray-600">
                {{ app()->getLocale() === 'ar' ? 'عدد النتائج:' : 'Results:' }} 
                <span class="font-semibold">{{ $cars->total() }}</span>
            </div>
        </div>

        <!-- Cars Grid -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($cars as $car)
                <div class="border rounded-xl overflow-hidden hover:shadow-lg transition transform hover:-translate-y-1 reveal bg-white">
                    <!-- Thumbnail -->
                    <a href="{{ route('cars.show', $car) }}" class="block">
                        <div class="relative aspect-video bg-gray-100 overflow-hidden">
                            @php
                                $thumb = $car->primary_image_url ?? ($car->main_image ? asset('storage/' . $car->main_image) : null);
                            @endphp
                            @if($thumb)
                                <img src="{{ $thumb }}" alt="{{ $car->image_alt_text ?? ($car->carModel->brand->name . ' ' . $car->carModel->name) }}" title="{{ $car->image_title ?? '' }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">{{ app()->getLocale() === 'ar' ? 'لا توجد صورة' : 'No Image' }}</div>
                            @endif
                            @if(in_array($car->status,['hot','new','sold']))
                                @php
                                    $statusLabels = [
                                        'hot' => app()->getLocale() === 'ar' ? 'عرض ساخن' : 'Hot',
                                        'new' => app()->getLocale() === 'ar' ? 'جديد' : 'New',
                                        'sold' => app()->getLocale() === 'ar' ? 'تم البيع' : 'Sold',
                                    ];
                                @endphp
                                <span class="absolute top-2 {{ app()->getLocale() === 'ar' ? 'right-2' : 'left-2' }} px-2 py-1 text-xs font-semibold rounded bg-amber-500 text-white capitalize">{{ $statusLabels[$car->status] ?? $car->status }}</span>
                            @endif
                        </div>
                    </a>

                    <div class="p-4">
                    <h3 class="font-bold text-lg mb-2">
                        {{ $car->carModel->brand->name }} {{ $car->carModel->name }}
                    </h3>
                    <div class="flex flex-wrap items-center gap-2 mb-3">
                        <span class="inline-flex items-center px-2 py-1 bg-green-50 text-green-700 text-xs rounded">✔ {{ app()->getLocale() === 'ar' ? 'فحص معتمد' : 'Inspection Certified' }}</span>
                        <span class="inline-flex items-center px-2 py-1 bg-blue-50 text-blue-700 text-xs rounded">⚙ {{ app()->getLocale() === 'ar' ? 'ضمان على عربيتك' : 'Warranty' }}</span>
                        <span class="inline-flex items-center px-2 py-1 bg-purple-50 text-purple-700 text-xs rounded">🏦 {{ app()->getLocale() === 'ar' ? 'أنظمة تقسيط' : 'Installment Plans' }}</span>
                    </div>
                    <p class="text-gray-600 mb-2">{{ $car->trim }}</p>
                    <p class="text-gray-600 mb-2">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year' }}: {{ $car->year }}</p>
                    <p class="text-gray-600 mb-2">{{ app()->getLocale() === 'ar' ? 'المسافة المقطوعة' : 'Mileage' }}: {{ number_format($car->mileage) }} {{ app()->getLocale() === 'ar' ? 'كم' : 'km' }}</p>
                    <p class="text-xl font-bold mb-4">@price($car->price)</p>

                    <div class="space-y-2">
                        <a href="{{ route('cars.show', $car) }}"
                           class="block w-full text-center bg-brand-primary text-white px-4 py-2 rounded hover:bg-brand-primary/90 shadow-brand-glow transition">
                            {{ app()->getLocale() === 'ar' ? 'عرض التفاصيل' : 'View Details' }}
                        </a>
                        @if($waNumber)
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $waNumber) }}?text={{ urlencode(app()->getLocale() === 'ar' ? 'أريد تجربة قيادة لهذه السيارة: ' . $car->carModel->brand->name . ' ' . $car->carModel->name . ' (' . $car->year . ')' : 'I want to test drive this car: ' . $car->carModel->brand->name . ' ' . $car->carModel->name . ' (' . $car->year . ')') }}"
                               target="_blank"
                               class="flex items-center justify-center gap-2 w-full text-center bg-green-500 text-white px-3 py-2 rounded text-sm hover:bg-green-600 transition">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.62-6.003C.122 5.281 5.4 0 12.061 0c3.181 0 6.167 1.24 8.413 3.488A11.822 11.822 0 0124 11.992c-.003 6.627-5.281 11.905-11.944 11.905a11.95 11.95 0 01-6.003-1.617L.057 24zM6.6 19.36c1.676.995 3.276 1.591 5.392 1.592 5.448.003 9.886-4.429 9.889-9.869.003-5.462-4.415-9.89-9.881-9.893-5.452-.003-9.89 4.422-9.893 9.873a9.82 9.82 0 001.588 5.34l-.999 3.648 3.904-.691zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.767.967-.94 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.149-.173.198-.297.297-.495.099-.198.05-.372-.025-.521-.074-.149-.669-1.611-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.099 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                                {{ app()->getLocale() === 'ar' ? 'اعمل تيست درايف الآن' : 'Book Test Drive' }}
                            </a>
                        @endif
                    </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-8">
                    <p class="text-gray-600">{{ app()->getLocale() === 'ar' ? 'لا توجد سيارات متاحة حالياً' : 'No cars found matching your criteria.' }}</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $cars->links() }}
        </div>
    </div>
@endsection
