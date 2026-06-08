@extends('layouts.app')

@section('title', __('pages.terms_sell_title') . ' - ' . __('navigation.site_name'))

@section('content')
    <!-- Page Header -->
    <section class="bg-brand-dark text-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold">{{ __('pages.terms_sell_title') }}</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-5xl mx-auto">
                <!-- Header with emoji -->
                <div class="text-center mb-12">
                    <div class="text-6xl mb-4">🟢</div>
                    <h2 class="text-3xl font-bold text-brand-dark mb-2">
                        @if(app()->getLocale() == 'ar')
                            شروط بيع العربية
                        @else
                            Selling Terms
                        @endif
                    </h2>
                </div>

                <div class="bg-white p-8 rounded-lg shadow-lg">
                    <div class="space-y-8">
                        <!-- Term 1 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">1</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        كل العربيات بتتراجع فنيًا بالكامل قبل البيع، ومعاها تقرير فحص معتمد من المعرض يوضح حالة السيارة (الموتور – الفتيس – البدن).
                                    @else
                                        All cars are fully inspected before sale and come with an official inspection report from the showroom detailing the car's condition (engine – gearbox – body).
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 2 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">2</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        المعرض بيضمن سلامة الحالة الفنية للعربية (موتور – فتيس) لمدة سنة من تاريخ الشراء.
                                    @else
                                        The showroom guarantees the mechanical condition of the car (engine – gearbox) for one year from the purchase date.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 3 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">3</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        أول صيانة بعد الشراء مجانًا.
                                    @else
                                        The first maintenance after purchase is  free.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 4 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">4</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        خصومات لحد 20% على الصيانات والتلميع وتركيب الاسكرينات.
                                    @else
                                        Up to 20% discount on maintenance, polishing, and screen protection services.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 5 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">5</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        العميل يقدر يعمل تيست درايف (تجربة قيادة) قبل الشراء.
                                    @else
                                        Customer can request a test drive before purchase.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 6 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">6</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        المعاينة والفحص متاحين في أي وقت خلال مواعيد العمل.
                                    @else
                                        Inspection and check-up are available anytime during working hours.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 7 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">7</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        التقسيط متاح عن طريق البنوك، أو شركات التمويل، أو بشكل مباشر من المعرض.
                                    @else
                                        Installment plans are available through banks, finance companies, or directly from the showroom.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 8 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">8</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        يحق للعميل فحص العربية في مركز خارجي على نفقته قبل الشراء.
                                    @else
                                        Customer has the right to inspect the car at an external service center at their own expense before purchase.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 9 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">9</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        عقد البيع النهائي بيكون عقد مسجل أو توكيل بيع حسب رغبة العميل.
                                    @else
                                        The final sales contract is issued as a registered contract or power of attorney, according to the customer's preference.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Term 10 -->
                        <div class="flex {{ app()->getLocale() == 'ar' ? 'flex-row-reverse' : '' }} items-start">
                            <div class="{{ app()->getLocale() == 'ar' ? 'mr-6' : 'ml-6' }} flex-shrink-0">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center text-green-600 font-bold text-lg">10</div>
                            </div>
                            <div class="flex-1">
                                <p class="text-gray-800 text-lg leading-relaxed">
                                    @if(app()->getLocale() == 'ar')
                                        لو قدامك عربية عجباك خارج المعرض، بنشتريها ونقسطهالك بنفس نظام المعرض.
                                    @else
                                        If you find a car you like outside the showroom, we can purchase it and provide you with the same installment plan as offered by the showroom.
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
