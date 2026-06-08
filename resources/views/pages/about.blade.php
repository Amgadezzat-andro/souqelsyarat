@extends('layouts.app')

@section('title', __('navigation.about') . ' - ' . __('navigation.site_name'))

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

        .scale-infinity {
            animation: scalePulse 2s ease-in-out infinite;
        }

        @keyframes scalePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
    </style>
    <!-- Page Header -->
    <section class="bg-gradient-to-r from-black via-gray-900 to-black text-white py-16" style="background: linear-gradient(180deg, #000000 0%, #0b0b0b 60%, #383636ff 100%);">
        <div class="container mx-auto px-4">
            <h1 class="text-4xl ">
                <span id="typing-h1" class="typing"></span>
            </h1>
        </div>
    </section>

    <!-- Our Story -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-3xl font-bold mb-6 ">
                    <span id="typing-story" class="typing"></span>
                </h2>
                <p class="text-lg text-gray-700 leading-relaxed mb-8">
                    @if(app()->getLocale() === 'ar')
                        في سوق السيارات، بنوفرلك المكان الأمثل لبيع وشراء العربيات المستعملة والزيرو بكل سهولة وأمان. هدفنا إننا نسهّل تجربة البيع والشراء ونخليها أسرع، أوضح، وأكتر شفافية لكل عملائنا في مصر.<br><br>
                        سواء بتدور على عربية جديدة تناسب احتياجاتك، أو عايز تبيع عربيتك بأفضل سعر في السوق — إحنا هنا علشان نساعدك خطوة بخطوة.
                    @else
                        In the car market, we provide you with the ideal place to buy and sell used and zero cars with ease and safety. Our goal is to facilitate the buying and selling experience and make it faster, clearer, and more transparent for all our customers in Egypt.<br><br>
                        Whether you're looking for a new car that suits your needs, or want to sell your car at the best price in the market — we're here to help you step by step.
                    @endif
                </p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-12">
                    <div>
                        <h3 class="text-2xl font-bold mb-4 text-brand-dark ">
                            <span id="typing-mission" class="typing"></span>
                        </h3>
                        <p class="text-gray-700">
                            @if(app()->getLocale() === 'ar')
                                رسالتنا: نغيّر مفهوم بيع وشراء العربيات في مصر من خلال تجربة رقمية حديثة تجمع بين الشفافية، الثقة، والسرعة
                            @else
                                Our message: We change the concept of buying and selling cars in Egypt through a modern digital experience that combines transparency, trust, and speed
                            @endif
                        </p>
                    </div>
                    <div>
                        <h3 class="text-2xl font-bold mb-4 text-brand-dark">
                            <span id="typing-why-choose" class="typing"></span>
                        </h3>
                        <ul class="text-gray-700 list-disc list-inside space-y-2">
                            @if(app()->getLocale() === 'ar')
                                <li>اختيارات متنوعة من العربيات المستعملة والزيرو بكل الفئات والموديلات.</li>
                                <li>تقييم دقيق وسعر عادل عند بيع عربيتك عن طريق فحص شامل من تيم فني مختص</li>
                                <li>دعم مستمر من فريقنا عشان تلاقي أو تبيع عربيتك براحة تامة</li>
                                <li>ضمان لمدة سنة علي المستعمل</li>
                                <li>٧ ايام  استبدال للعربية المستعملة</li>
                                <li>بنوفرلك اي نوع عرب محتاجها حتي لو مش عندنا</li>
                                <li>استشارات مجانية من خبراء سوق السيارات</li>
                                <li>إمكانية الفحص قبل الشراء لضمان الجودة.</li>
                            @else
                                <li>Diverse choices of used and new cars in all categories and models.</li>
                                <li>Accurate evaluation and fair price when selling your car through a comprehensive inspection by a specialized technical team.</li>
                                <li>Continuous support from our team so you can find or sell your car with complete comfort.</li>
                                <li>Warranty for one year on used cars.</li>
                                <li>7 days  exchange for used cars.</li>
                                <li>We provide you with any type of car you need even if it's not with us.</li>
                                <li>Free consultations from car market experts.</li>
                                <li>Possibility of inspection before purchase to ensure quality.</li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-center mb-12 text-shine">
                <span id="typing-stats-about" class="typing"></span>
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-brand-primary counter" data-target="300">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            مبيعات
                        @else
                            Sales
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-green-600 counter" data-target="250">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            مشتريات
                        @else
                            Purchases
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-blue-600 counter" data-target="25000">0</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            عميل زرونا خلال السنة
                        @else
                            Customers visited during the year
                        @endif
                    </p>
                </div>
                <div class="text-center scroll-animate">
                    <div class="text-4xl font-bold text-purple-600">2025</div>
                    <p class="text-gray-600">
                        @if(app()->getLocale() === 'ar')
                            السنة
                        @else
                            Year
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
const textsAbout = {
    h1: '{{ __('pages.about_title') }}',
    story: '{{ __('pages.our_story') }}',
    stats: '{{ app()->getLocale() === 'ar' ? 'إحصائياتنا في 2025' : 'Our Statistics in 2025' }}',
    mission: '{{ __('pages.our_mission') }}',
    why: '{{ app()->getLocale() === 'ar' ? 'ليه تختار سوق السيارات؟' : 'Why Choose the Car Market?' }}'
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
    typeText('typing-h1', textsAbout.h1);
    typeText('typing-story', textsAbout.story);
    typeText('typing-stats-about', textsAbout.stats);
    typeText('typing-mission', textsAbout.mission);
    typeText('typing-why-choose', textsAbout.why);
});
</script>

<style>
.typing {
    padding-right: 4px;
    animation: blink 0.8s infinite;
}

@keyframes blink {
    50% { border-color: transparent; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Counter animation
    const counters = document.querySelectorAll('.counter');
    const speed = 200; // The lower the slower

    counters.forEach(counter => {
        const updateCount = () => {
            const target = +counter.getAttribute('data-target');
            const count = +counter.innerText;

            // Lower inc to slow and higher to slow
            const inc = target / speed;

            // Check if target is reached
            if (count < target) {
                // Add inc to count and output in counter
                counter.innerText = Math.ceil(count + inc);
                // Call function every ms
                setTimeout(updateCount, 1);
            } else {
                counter.innerText = target;
            }
        };

        // Observer to trigger when in view
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        updateCount();
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.5 });
            observer.observe(counter);
        } else {
            updateCount();
        }
    });
});
</script>
@endpush
