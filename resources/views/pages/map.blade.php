@extends('layouts.app')

@section('title', __('pages.map_title') . ' - ' . __('navigation.site_name'))

@section('content')
    <!-- Page Header -->
    <section class="bg-brand-dark text-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold mb-2">{{ __('pages.map_title') }}</h1>
            <p class="text-xl">{{ __('pages.map_subtitle') }}</p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Contact Info -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h2 class="text-2xl font-bold mb-6">{{ __('pages.contact_info') }}</h2>
                    <div class="space-y-4">
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-1">{{ __('pages.address') }}</h3>
                            <p class="text-gray-600">سوق السيارات – المعادي، الأوتوستراد بجوار بنك مصر</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-1">{{ __('pages.phone') }}</h3>
                            <p class="text-gray-600">
                                <a href="tel:+201005003993" class="hover:underline">01005003993</a>
                                <span class="mx-2">•</span>
                                <a href="tel:17508" class="hover:underline">17508</a>
                            </p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-1">{{ __('pages.email') }}</h3>
                            <p class="text-gray-600">info@souqelsyarat.com</p>
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-700 mb-1">{{ __('pages.working_hours') }}</h3>
                            @if(app()->getLocale() === 'ar')
                                <p class="text-gray-600">كل ايام الاسبوع من 12 ظ الى 10 م</p>
                            @else
                                <p class="text-gray-600">All days from 12 PM to 10 PM</p>
                            @endif
                        </div>
                    </div>
                    <div class="mt-6">
                        <a href="https://maps.google.com" target="_blank" class="bg-brand-primary text-white px-6 py-3 rounded hover:bg-brand-primary/90 inline-block w-full text-center shadow-brand-glow">
                            {{ __('pages.get_directions') }}
                        </a>
                    </div>
                </div>

                <!-- Map -->
                <div class="lg:col-span-2">
                    <div class="bg-gray-200 rounded-lg overflow-hidden" style="height: 500px;">
                        <!-- Google Maps iframe will go here -->
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3456.0!2d31.2585!3d29.9595!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjlCsDU3JzM0LjIiTiAzMcKwMTUnMzAuNiJF!5e0!3m2!1sen!2seg!4v1234567890"
                            width="100%"
                            height="500"
                            style="border:0;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
