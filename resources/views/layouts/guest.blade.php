<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=cairo:400,500,600,700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <link href="{{ mix('css/app.css') }}" rel="stylesheet">
    </head>
    <body class="font-sans text-brand-dark antialiased bg-gradient-to-br from-brand-dark/5 to-brand-primary/10">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
            <!-- Logo -->
            <div class="mb-8">
                <a href="{{ route('home') }}" class="block">
                    <x-logo variant="dark" size="md" :show-name="false" />
                </a>
            </div>

            <!-- Card -->
            <div class="w-full sm:max-w-md bg-white shadow-xl rounded-lg overflow-hidden">
                <div class="px-8 py-6">
                    {{ $slot }}
                </div>
            </div>

            <!-- Back to Home -->
            <div class="mt-6">
                <a href="{{ route('home') }}" class="text-sm text-brand-dark/70 hover:text-brand-primary transition">
                    ← Back to Homepage
                </a>
            </div>
        </div>

        <script src="{{ mix('js/app.js') }}"></script>
    </body>
</html>
