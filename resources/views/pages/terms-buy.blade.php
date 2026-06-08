@extends('layouts.app')

@section('title', __('pages.terms_buy_title') . ' - ' . __('navigation.site_name'))

@section('content')
    <!-- Page Header -->
    <section class="bg-brand-dark text-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold">{{ __('pages.terms_buy_title') }}</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <!-- Header -->
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-brand-dark mb-2">
                        @if(app()->getLocale() == 'ar')
                            شروط شراء العربية
                        @else
                            Buying Terms
                        @endif
                    </h2>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="space-y-8">
                        <!-- Term 1 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">1</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        الموديل يكون من 2016 فيما أعلى.
                                    @else
                                        The car model must be 2016 or newer.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 2 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">2</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        العربية مايكونش فيها دهان أو خبطات في القوايم الداخلية.
                                    @else
                                        The car must have no paint or dents on the inner pillars.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 3 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">3</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        العربية مايكونش اتصلح فيها الفتيس أو الموتور قبل كده.
                                    @else
                                        The car must have no previous repairs to the gearbox or engine.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 4 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">4</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        السقف يكون فابريكة ومش مرشوش.
                                    @else
                                        The roof must be original and not repainted.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 5 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">5</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        الحالة العامة للعربية تكون ممتازة جدًا.
                                    @else
                                        The overall condition of the car must be very good.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 6 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">6</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        عداد الكيلومترات مايزدش عن 100,000 كم لكل الماركات،<br>
                                        ماعدا العربيات الكوري والياباني لحد 130,000 كم.
                                    @else
                                        The mileage must not exceed 100,000 km for all brands,<br>
                                        except for Korean and Japanese cars (up to 130,000 km).
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 7 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">7</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        العربية تكون مسجلة باسمك.
                                    @else
                                        The car must be registered in your name.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 8 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">8</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        ممكن نشتري العربية بتوكيل لو المالك الأصلي هو اللي ماضي التوكيل.
                                    @else
                                        We can also buy the car under a power of attorney if the owner is the one authorizing it.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 9 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">9</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        ما بنشتريش العربيات الهايبرد أو الكهربا أو اللي شغالة بالغاز الطبيعي.
                                    @else
                                        We do not buy hybrid, electric, or natural gas-powered cars.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 10 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold text-lg">10</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        رخصة العربية تكون سارية.
                                    @else
                                        The car's license must be valid.
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t">
                    <p class="text-sm text-gray-600">{{ __('navigation.all_rights_reserved') }} &copy; {{ date('Y') }} {{ __('navigation.site_name') }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
