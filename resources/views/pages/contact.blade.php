@extends('layouts.app')

@section('title', __('pages.contact_title') . ' - ' . __('navigation.site_name'))

@section('content')
   <style>
        .text-shine {
            background: linear-gradient(45deg, #000, #fff, #000);
            background-size: 200% 200%;
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shine 3s ease-in-out infinite;
        }

        @keyframes shine {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .scale-infinity {
            animation: scalePulse 2s ease-in-out infinite;
        }

        @keyframes scalePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        /* Social icons */
        .social-icons { display: flex; gap: .5rem; align-items: center; margin-top: .75rem; }
        .social-btn {
            display: inline-flex; align-items: center; justify-content: center;
            width: 44px; height: 44px; border-radius: 8px; background: rgba(0,0,0,0.04);
            transition: transform 220ms cubic-bezier(.2,.8,.2,1), box-shadow 220ms ease;
            color: #111;
        }
        .social-btn svg { width: 20px; height: 20px; transition: transform 260ms ease, opacity 260ms ease; }
        .social-btn:hover { transform: translateY(-3px) scale(1.05); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        .social-btn:hover svg { transform: scale(1.15) rotate(8deg); }
        .social-btn.attention { animation: pulse 1.6s ease-in-out infinite; }
        .social-btn.disabled { opacity: .36; pointer-events: none; cursor: default; }
    </style>
    <!-- Page Header -->
    <section class="bg-brand-dark text-white py-16" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #121212 100%);>
        <div class="container mx-auto px-4">
            <h1 class="text-4xl font-bold mb-2">
                <span id="typing-contact-h1" class="typing"></span>
            </h1>
            <p class="text-xl text-shine">{{ __('pages.contact_subtitle') }}</p>
        </div>
    </section>

    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <!-- Contact Information -->
                <div>
                    @php
                        $contactPhone = \App\Models\Setting::get('contact_phone');
                        $hotline = \App\Models\Setting::get('contact_hotline');
                        $contactEmail = \App\Models\Setting::get('contact_email');
                        // Ensure a WhatsApp number is available; fallback to requested mobile
                        $forcedWhatsapp = '01005003993';
                        $whatsappNumber = \App\Models\Setting::get('whatsapp_number') ?: $forcedWhatsapp;
                        $locationAr = \App\Models\Setting::get('contact_location_ar');
                        $locationEn = \App\Models\Setting::get('contact_location_en');
                        $fallbackLocation = \App\Models\Setting::get('contact_location');
                        $location = app()->getLocale() === 'ar' ? ($locationAr ?: $fallbackLocation) : ($locationEn ?: $fallbackLocation);

                        // Include both hotline and the requested mobile in the visible phones list
                        $phones = collect([$hotline, $contactPhone, '01005003993', '17508'])
                            ->filter()
                            ->flatMap(function($p){
                                return collect(preg_split('/[,\n]/', $p))
                                    ->map(fn($x) => trim($x))
                                    ->filter();
                            })
                            ->unique()
                            ->values();

                        $emails = collect([$contactEmail])
                            ->filter()
                            ->flatMap(function($e){
                                return collect(preg_split('/[,\n]/', $e))
                                    ->map(fn($x) => trim($x))
                                    ->filter();
                            })
                            ->unique()
                            ->values();
                    @endphp

                    <h2 class="text-2xl font-bold mb-6">
                        <span id="typing-contact-info" class="typing"></span>
                    </h2>
                    <div class="space-y-6">
                        @if($phones->count())
                            <div class="flex items-start">
                                <div class="bg-brand-primary/10 p-3 scale-infinity rounded-lg {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                    <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">{{ __('pages.phone') }}</h3>
                                    @foreach($phones as $p)
                                        <p class="text-gray-600"><a href="tel:{{ preg_replace('/[^0-9+]/','',$p) }}" class="hover:underline">{{ $p }}</a></p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($emails->count())
                            <div class="flex items-start">
                                <div class="bg-brand-primary/10 scale-infinity p-3 rounded-lg {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                    <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">{{ __('pages.email') }}</h3>
                                    @foreach($emails as $e)
                                        <p class="text-gray-600"><a href="mailto:{{ $e }}" class="hover:underline">{{ $e }}</a></p>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if($location)
                            <div class="flex items-start">
                                <div class="bg-brand-primary/10 p-3 scale-infinity rounded-lg {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                    <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="font-semibold mb-1">{{ __('pages.address') }}</h3>
                                    <p class="text-gray-600 whitespace-pre-line">{{ $location }}</p>
                                </div>
                            </div>
                        @endif

                        <div class="flex items-start">
                            <div class="bg-brand-primary/10 p-3 scale-infinity rounded-lg {{ app()->getLocale() == 'ar' ? 'ml-4' : 'mr-4' }}">
                                <svg class="w-6 h-6 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                    <h3 class="font-semibold mb-1">{{ __('pages.working_hours') }}</h3>
                                    @if(app()->getLocale() === 'ar')
                                        <p class="text-gray-600">كل ايام الاسبوع من 12 ظ الى 10 م</p>
                                    @else
                                        <p class="text-gray-600">All days from 12 PM to 10 PM</p>
                                    @endif
                            </div>
                        </div>

                        <!-- Social Media Icons -->
                        <div class="mt-6 scroll-animate">
                            <h3 class="font-semibold mb-3">{{ app()->getLocale() === 'ar' ? 'تابعنا' : 'Follow Us' }}</h3>
                            @php
                                $facebook = \App\Models\Setting::get('facebook_url');
                                $instagram = \App\Models\Setting::get('instagram_url');
                                $youtube = \App\Models\Setting::get('youtube_url');
                                $tiktok = \App\Models\Setting::get('tiktok_url');
                            @endphp
                            <div class="social-icons">
                                @if($facebook)
                                    <a href="https://www.facebook.com/share/1D5hEtjzcD/?mibextid=wwXIfr" target="_blank" rel="noopener" class="social-btn attention" aria-label="Facebook">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07c0 4.99 3.66 9.13 8.44 9.93v-7.03H8.9v-2.9h1.54V9.41c0-1.52.9-2.36 2.28-2.36.66 0 1.35.12 1.35.12v1.49h-.77c-.76 0-.99.47-.99.95v1.14h1.68l-.27 2.9h-1.41v7.03C18.34 21.2 22 17.06 22 12.07z"/></svg>
                                    </a>
                                @else
                                    <span class="social-btn " title="{{ app()->getLocale() === 'ar' ? 'أضف رابط الفيسبوك في الإعدادات' : 'Add Facebook URL in settings' }}">
                                    <a href="https://www.facebook.com/share/1D5hEtjzcD/?mibextid=wwXIfr" target="_blank" rel="noopener" class="social-btn attention" aria-label="Facebook">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M22 12.07C22 6.48 17.52 2 12 2S2 6.48 2 12.07c0 4.99 3.66 9.13 8.44 9.93v-7.03H8.9v-2.9h1.54V9.41c0-1.52.9-2.36 2.28-2.36.66 0 1.35.12 1.35.12v1.49h-.77c-.76 0-.99.47-.99.95v1.14h1.68l-.27 2.9h-1.41v7.03C18.34 21.2 22 17.06 22 12.07z"/></svg>
                                    </a>
                                    </span>
                                @endif
                                @if($instagram)
                                    <a href="https://www.instagram.com/souqelsyaraat?igsh=MXRhcW5hNnRhMzY4OA==" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm8 4a1 1 0 110 2 1 1 0 010-2zm-4 1.5A4.5 4.5 0 1015.5 12 4.5 4.5 0 0011 7.5zM4 7a3 3 0 013-3h10a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7z"/></svg>
                                    </a>
                                @else
                                    <span class="social-btn " title="{{ app()->getLocale() === 'ar' ? 'أضف رابط الانستجرام في الإعدادات' : 'Add Instagram URL in settings' }}">
                                    <a href="https://www.instagram.com/souqelsyaraat?igsh=MXRhcW5hNnRhMzY4OA==" target="_blank" rel="noopener" class="social-btn" aria-label="Instagram">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7 2C4.24 2 2 4.24 2 7v10c0 2.76 2.24 5 5 5h10c2.76 0 5-2.24 5-5V7c0-2.76-2.24-5-5-5H7zm8 4a1 1 0 110 2 1 1 0 010-2zm-4 1.5A4.5 4.5 0 1015.5 12 4.5 4.5 0 0011 7.5zM4 7a3 3 0 013-3h10a3 3 0 013 3v10a3 3 0 01-3 3H7a3 3 0 01-3-3V7z"/></svg>
                                    </a>
                                    </span>
                                @endif

                                <!-- {{-- YouTube --}}
                                @if($youtube)
                                    <a href="{{ $youtube }}" target="_blank" rel="noopener" class="social-btn" aria-label="YouTube">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2s-.2-1.7-.8-2.5c-.8-.9-1.7-.9-2.1-1-2.9-.2-7.3-.2-7.3-.2h-.1s-4.4 0-7.3.2c-.4.1-1.3.1-2.1 1C1.2 4.5 1 6.2 1 6.2S1 8 1 9.8v2.4C1 15.9 3 18 3 18s1.7.8 3.2.9c2.3.2 9.7.2 9.7.2s4.4 0 7.3-.2c.4-.1 1.3-.1 2.1-1 .6-.8.8-2.5.8-2.5s.2-2.1.2-4.2c0-2.1-.2-4.2-.2-4.2zM9.8 15.1V8.9l6.2 3.1-6.2 3.1z"/></svg>
                                    </a>
                                @else
                                    <span class="social-btn " title="{{ app()->getLocale() === 'ar' ? 'أضف رابط اليوتيوب في الإعدادات' : 'Add YouTube URL in settings' }}">
                                    <a href="{{ $youtube }}" target="_blank" rel="noopener" class="social-btn" aria-label="YouTube">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M23.5 6.2s-.2-1.7-.8-2.5c-.8-.9-1.7-.9-2.1-1-2.9-.2-7.3-.2-7.3-.2h-.1s-4.4 0-7.3.2c-.4.1-1.3.1-2.1 1C1.2 4.5 1 6.2 1 6.2S1 8 1 9.8v2.4C1 15.9 3 18 3 18s1.7.8 3.2.9c2.3.2 9.7.2 9.7.2s4.4 0 7.3-.2c.4-.1 1.3-.1 2.1-1 .6-.8.8-2.5.8-2.5s.2-2.1.2-4.2c0-2.1-.2-4.2-.2-4.2zM9.8 15.1V8.9l6.2 3.1-6.2 3.1z"/></svg>
                                    </a>
                                </span>
                                @endif -->

                                {{-- TikTok --}}
                                @if($tiktok)
                                    <a href="https://www.tiktok.com/@souqelsyarat?_r=1&_t=ZS-92PBW0eFj7Y" target="_blank" rel="noopener" class="social-btn" aria-label="TikTok">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2h-2v7.1a4.4 4.4 0 0 1-4.4-4.4H8.1A6.4 6.4 0 1 0 14.5 11V7.5h2V2z"/></svg>
                                    </a>
                                @else
                                    <span class="social-btn " title="{{ app()->getLocale() === 'ar' ? 'أضف رابط تيك توك في الإعدادات' : 'Add TikTok URL in settings' }}">
                                    <a href="https://www.tiktok.com/@souqelsyarat?_r=1&_t=ZS-92PBW0eFj7Y" target="_blank" rel="noopener" class="social-btn" aria-label="TikTok">
                                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M16.5 2h-2v7.1a4.4 4.4 0 0 1-4.4-4.4H8.1A6.4 6.4 0 1 0 14.5 11V7.5h2V2z"/></svg>
                                    </a>
                                    </span>
                                @endif

                            </div>
                        </div>
                    </div>

                    @if($whatsappNumber)
                        <div class="mt-8 scroll-animate">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/','',$whatsappNumber) }}" target="_blank" class="bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 inline-flex items-center" aria-label="WhatsApp">
                                <svg class="w-5 h-5 {{ app()->getLocale() == 'ar' ? 'ml-2' : 'mr-2' }}" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/>
                                </svg>
                                {{ app()->getLocale() === 'ar' ? 'واتساب' : 'whatsapp' }}
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Contact Form -->
                <div>
                    <h2 class="text-2xl font-bold mb-6 scale-infinity">
                        <span id="typing-send-message" class="typing"></span>
                    </h2>
                    @if(session('success'))
                        <div class="p-4 mb-4 rounded bg-green-50 text-green-700 border border-green-200">
                            {{ session('success') }}
                        </div>
                    @endif
                    <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label for="name" class="block font-semibold mb-2">{{ __('pages.your_name') }}</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" class="w-full p-3 border rounded @error('name') border-red-500 @enderror" required>
                            @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="block font-semibold mb-2">{{ __('pages.your_email') }}</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" class="w-full p-3 border rounded @error('email') border-red-500 @enderror">
                            @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="block font-semibold mb-2">{{ __('pages.your_phone') }}</label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" class="w-full p-3 border rounded @error('phone') border-red-500 @enderror">
                            @error('phone')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="subject" class="block font-semibold mb-2">{{ __('pages.subject') }}</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" class="w-full p-3 border rounded @error('subject') border-red-500 @enderror">
                            @error('subject')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="message" class="block font-semibold mb-2">{{ __('pages.message') }}</label>
                            <textarea id="message" name="message" rows="5" class="w-full p-3 border rounded @error('message') border-red-500 @enderror" required>{{ old('message') }}</textarea>
                            @error('message')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="bg-brand-primary scroll-animate text-white px-6 py-3 rounded hover:bg-brand-primary/90 font-semibold shadow-brand-glow">
                            {{ __('pages.send') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
const textsContact = {
    h1: '{{ __('pages.contact_title') }}',
    info: '{{ __('pages.contact_info') }}',
    send: '{{ __('pages.send_message') }}'
};
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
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
    typeText('typing-contact-h1', textsContact.h1);
    typeText('typing-contact-info', textsContact.info);
    typeText('typing-send-message', textsContact.send);
});
</script>

<style>
.typing {
    border-right: 2px solid #000;
    padding-right: 4px;
    animation: blink 0.8s infinite;
}

@keyframes blink {
    50% { border-color: transparent; }
}
</style>
@endpush
