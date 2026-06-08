@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'العروض والخدمات' : 'Offers & Services')

@section('content')
@php
    $isAr = app()->getLocale() === 'ar';
    $whatsappNumber = \App\Models\Setting::get('whatsapp_number');
    $contactPhone = \App\Models\Setting::get('contact_phone');
@endphp
    <div class="container mx-auto px-4 py-10">
        <div class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-bold text-brand-dark">{{ $isAr ? 'العروض والخدمات' : 'Offers & Services' }}</h1>
            <p class="text-gray-500 mt-2">{{ $isAr ? 'تعرف على أحدث عروضنا وخدماتنا المميزة' : 'Discover our latest offers and premium services' }}</p>
        </div>

        @if($offers->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($offers as $offer)
                    <div class="group flex flex-col bg-white border border-gray-100 rounded-2xl p-6 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 scroll-animate">
                        {{-- Validity badge --}}
                        <div class="mb-4">
                            @if($offer->validity)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-brand-primary/10 text-brand-primary">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $isAr ? 'ساري حتى' : 'Valid until' }} {{ $offer->validity->format('M d, Y') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-medium rounded-full bg-green-50 text-green-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                    {{ $isAr ? 'عرض دائم' : 'Ongoing' }}
                                </span>
                            @endif
                        </div>

                        <h3 class="font-bold text-xl text-brand-dark mb-3 {{ $isAr ? 'text-right' : '' }}">{{ $offer->localized_title }}</h3>
                        <p class="text-gray-600 leading-relaxed mb-6 flex-1 whitespace-pre-line {{ $isAr ? 'text-right' : '' }}">{{ $offer->localized_description }}</p>

                        <div class="space-y-2 mt-auto">
                            @if($whatsappNumber)
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsappNumber) }}?text={{ urlencode(($isAr ? 'مهتم بـ: ' : "I'm interested in: ") . $offer->localized_title) }}"
                                   target="_blank" rel="noopener"
                                   class="flex items-center justify-center gap-2 w-full bg-green-600 text-white px-4 py-2.5 rounded-lg hover:bg-green-700 transition font-medium">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.62-6.003C.122 5.281 5.4 0 12.061 0c3.181 0 6.167 1.24 8.413 3.488A11.822 11.822 0 0124 11.992c-.003 6.627-5.281 11.905-11.944 11.905a11.95 11.95 0 01-6.003-1.617L.057 24zM6.6 19.36c1.676.995 3.276 1.591 5.392 1.592 5.448.003 9.886-4.429 9.889-9.869.003-5.462-4.415-9.89-9.881-9.893-5.452-.003-9.89 4.422-9.893 9.873a9.82 9.82 0 001.588 5.34l-.999 3.648 3.904-.691zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.767.967-.94 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.149-.173.198-.297.297-.495.099-.198.05-.372-.025-.521-.074-.149-.669-1.611-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.099 3.2 5.077 4.487.709.306 1.262.489 1.694.626.712.227 1.36.195 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                                    {{ $isAr ? 'واتساب' : 'WhatsApp' }}
                                </a>
                            @endif
                            @if($contactPhone)
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}"
                                   class="flex items-center justify-center gap-2 w-full bg-brand-primary text-white px-4 py-2.5 rounded-lg hover:bg-brand-primary/90 shadow-brand-glow transition font-medium">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                    </svg>
                                    {{ $isAr ? 'اتصل الآن' : 'Call Now' }}
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $offers->links() }}
            </div>
        @else
            <div class="max-w-md mx-auto text-center py-16">
                <div class="mx-auto w-20 h-20 flex items-center justify-center rounded-full bg-brand-primary/10 mb-5">
                    <svg class="w-10 h-10 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7" />
                    </svg>
                </div>
                <h2 class="text-lg font-semibold text-brand-dark">{{ $isAr ? 'لا توجد عروض حالياً' : 'No offers at the moment' }}</h2>
                <p class="text-gray-500 mt-1">{{ $isAr ? 'تابعنا قريباً للاطلاع على أحدث العروض والخدمات.' : 'Check back soon for our latest offers and services.' }}</p>
            </div>
        @endif
    </div>
@endsection
