@extends('layouts.app')

@section('title', __('pages.privacy_title') . ' - ' . __('navigation.site_name'))

@section('content')
    <!-- Page Header -->
    <section class="bg-brand-dark text-white py-16">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold">{{ __('pages.privacy_title') }}</h1>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow">
                <p class="text-lg text-gray-700 mb-8">
                    {{ __('pages.privacy_intro') }}
                </p>

                <div class="space-y-8">
                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.info_collection') }}</h2>
                        <p class="text-gray-700">{{ __('pages.info_collection_text') }}</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.info_use') }}</h2>
                        <p class="text-gray-700">{{ __('pages.info_use_text') }}</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.info_protection') }}</h2>
                        <p class="text-gray-700">{{ __('pages.info_protection_text') }}</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.info_sharing') }}</h2>
                        <p class="text-gray-700">{{ __('pages.info_sharing_text') }}</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.cookies') }}</h2>
                        <p class="text-gray-700">{{ __('pages.cookies_text') }}</p>
                    </div>

                    <div>
                        <h2 class="text-2xl font-bold mb-4 text-brand-dark">{{ __('pages.contact_privacy') }}</h2>
                        <p class="text-gray-700">{{ __('pages.contact_privacy_text') }}</p>
                    </div>
                </div>

                <div class="mt-8 pt-8 border-t">
                    <p class="text-sm text-gray-600">{{ __('navigation.all_rights_reserved') }} &copy; {{ date('Y') }} {{ __('navigation.site_name') }}</p>
                </div>
            </div>
        </div>
    </section>
@endsection
