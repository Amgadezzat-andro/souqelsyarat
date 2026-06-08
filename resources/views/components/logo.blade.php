@props([
    'variant' => 'dark', // dark | white | sidebar | footer ("dark" = colored / default logo for light backgrounds)
    'size' => 'md',       // xs | sm | md | lg | xl
    'showName' => true,
    'class' => ''
])

@php
    $sizeMap = [
        'xs' => 'h-6 w-auto',
        'sm' => 'h-8 w-auto',
        'md' => 'h-10 w-auto',
        'lg' => 'h-12 w-auto',
        'xl' => 'h-16 w-auto',
    ];
    $sizeClass = $sizeMap[$size] ?? $sizeMap['md'];

    // Text color logic based on variant
    $textClass = match($variant) {
        'white', 'footer', 'sidebar' => 'text-white',
        default => 'text-gray-900'
    };

    // Optional name style (can be themed later)
    $nameClass = 'font-bold tracking-tight';

    // File candidates
    $baseLogoPath = public_path('images/souqlogo.png');
    $whiteLogoPath = public_path('images/souqlogo-white.png'); // optional dedicated white version
    $darkLogoPath  = public_path('images/souqlogo-dark.png');  // optional dedicated dark/colored version

    $hasBase  = file_exists($baseLogoPath);
    $hasWhite = file_exists($whiteLogoPath);
    $hasDark  = file_exists($darkLogoPath);

    // Decide which physical file to serve
    $resolvedFile = $baseLogoPath; // default
    if(in_array($variant, ['white','footer','sidebar'])) {
        if($hasWhite) { $resolvedFile = $whiteLogoPath; }
    } elseif($variant === 'dark') {
        if($hasDark) { $resolvedFile = $darkLogoPath; }
        else if($hasBase) { $resolvedFile = $baseLogoPath; }
    } else {
        // fallback for any other custom variant names -> base
        $resolvedFile = $hasBase ? $baseLogoPath : $whiteLogoPath;
    }

    $publicFile = str_replace(public_path(), '', $resolvedFile); // /images/...
    $hasLogo = file_exists($resolvedFile);

    // Whether we should force invert (only if variant demands white but no dedicated white file)
    $needsInvert = in_array($variant, ['white','footer','sidebar']) && !$hasWhite;
@endphp

<span class="inline-flex items-center {{ app()->getLocale() === 'ar' ? 'space-x-reverse' : '' }} space-x-2 {{$class}}">
    @if($hasLogo)
        <img
            src="{{ asset(ltrim($publicFile, '/')) }}"
            alt="{{ config('app.name') }} logo"
            class="select-none {{$sizeClass}}
                {{ $needsInvert ? 'brightness-0 invert' : '' }}
                {{ $variant === 'sidebar' ? 'brightness-110 drop-shadow-lg' : '' }}
            "
            loading="lazy"
            decoding="async"
            width="160" height="48"
        />
    @else
        <!-- Fallback simplified mark (temporary) -->
    <svg class="{{$sizeClass}} {{ in_array($variant, ['white','footer','sidebar']) ? 'text-white' : 'text-brand-primary' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
        </svg>
    @endif

    @if($showName)
        <span class="{{$nameClass}} {{$textClass}} text-lg md:text-xl whitespace-nowrap">
            {{ config('app.name') }}
        </span>
    @endif
</span>
