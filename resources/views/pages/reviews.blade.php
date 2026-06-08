@extends('layouts.app')

@section('title', (app()->getLocale() === 'ar' ? 'آراء العملاء' : 'Customer Reviews') . ' - ' . __('navigation.site_name'))

@section('content')
<style>
    .text-shine {
        background: linear-gradient(45deg, #000, #fff, #000);
        background-size: 200% 200%;
        background-clip: text;
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        animation: shine 3s ease-in-out infinite;
        font-weight: 800 !important;
    }

    @keyframes shine {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }

    .scroll-animate {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 1.2s ease-out, transform 1.2s ease-out;
    }

    .scroll-animate.active {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    .video-wrapper {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-wrapper iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }
</style>

<!-- Page Header -->
<section class="bg-gradient-to-r from-black via-gray-900 to-black text-white py-16" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #383636ff 100%);">
    <div class="container mx-auto px-4">
        <h1 class="text-4xl font-bold text-shine">
            <span id="typing-reviews-h1" class="typing"></span>
        </h1>
        <p class="mt-4 text-gray-300">{{ app()->getLocale() === 'ar' ? 'شاهد ما يقوله عملاؤنا عن خدماتنا' : 'See what our customers say about our services' }}</p>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Review 1 -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition scroll-animate overflow-hidden">
                <div class="video-wrapper">
                    <iframe 
                        src="https://www.youtube.com/embed/XD25-ponwmQ" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition scroll-animate overflow-hidden">
                <div class="video-wrapper">
                    <iframe 
                        src="https://www.youtube.com/embed/kpy_51W_YFI" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="bg-white rounded-xl shadow-lg hover:shadow-xl transition scroll-animate overflow-hidden">
                <div class="video-wrapper">
                    <iframe 
                        src="https://www.youtube.com/embed/bX_Gnvg5kOI" 
                        frameborder="0" 
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                        allowfullscreen
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
const textsReviews = {
    h1: '{{ app()->getLocale() === 'ar' ? 'آراء العملاء' : 'Customer Reviews' }}'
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
    typeText('typing-reviews-h1', textsReviews.h1);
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Scroll animation observer
    if ('IntersectionObserver' in window) {
        const scrollAnimateObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('active');
                    scrollAnimateObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.15,
            rootMargin: '0px 0px -100px 0px'
        });

        const scrollAnimateSections = document.querySelectorAll('.scroll-animate');
        scrollAnimateSections.forEach(section => {
            section.classList.add('opacity-0');
            scrollAnimateObserver.observe(section);
        });
    }
});
</script>
@endpush
@endsection

