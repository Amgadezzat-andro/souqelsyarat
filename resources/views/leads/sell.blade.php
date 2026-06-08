@extends('layouts.app')

@section('title', 'Sell Your Car')

@section('content')
   <style>
        .attention {
            animation: pulse 1.5s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                opacity: 1;
                transform: scale(1);
                color: #fff; /* default */
            }
            50% {
                opacity: 0.6;
                transform: scale(1.05);
                color: #ff6600; /* highlight color */
            }
        }

        .terms-bubble-small {
            position: relative;
            background: linear-gradient(135deg, #ff7e5f 0%, #f5964dff 100%);
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
            cursor: pointer;
            transition: all 0.3s ease;
            animation: bubbleFloat 3s ease-in-out infinite;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            display: inline-block;
            max-width: 300px;
            word-wrap: break-word;
        }

        .terms-bubble-small:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .terms-bubble-small::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-left: 8px solid transparent;
            border-right: 8px solid transparent;
            border-top: 8px solid #ff7e5f;
        }

        @keyframes bubbleFloat {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-5px);
            }
        }
    </style>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'أريد بيع سيارتي' : 'I Want to Sell My Car' }}</h1>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('sell.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div>
                    <label for="car_type_model" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'نوع/موديل السيارة *' : 'Car Type/Model *' }}</label>
                    <input type="text" id="car_type_model" name="car_type_model"
                           value="{{ old('car_type_model') }}"
                           class="w-full p-3 border rounded @error('car_type_model') border-red-500 @enderror"
                           required>
                    @error('car_type_model')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="edition_trim" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الفئة/النسخة' : 'Edition/Trim' }}</label>
                    <input type="text" id="edition_trim" name="edition_trim"
                           value="{{ old('edition_trim') }}"
                           class="w-full p-3 border rounded @error('edition_trim') border-red-500 @enderror">
                    @error('edition_trim')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="mileage" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الممشى (كم)' : 'Mileage (km)' }}</label>
                    <input type="number" id="mileage" name="mileage"
                           value="{{ old('mileage') }}"
                           class="w-full p-3 border rounded @error('mileage') border-red-500 @enderror"
                           min="0">
                    @error('mileage')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="asking_price" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'السعر المطلوب (جنيه)' : 'Asking Price (EGP)' }}</label>
                    <input type="number" id="asking_price" name="asking_price"
                           value="{{ old('asking_price') }}"
                           class="w-full p-3 border rounded @error('asking_price') border-red-500 @enderror"
                           step="0.01" min="0">
                    @error('asking_price')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="name" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'اسمك *' : 'Your Name *' }}</label>
                    <input type="text" id="name" name="name"
                           value="{{ old('name') }}"
                           class="w-full p-3 border rounded @error('name') border-red-500 @enderror"
                           required>
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'رقم الهاتف *' : 'Phone Number *' }}</label>
                    <input type="tel" id="phone" name="phone"
                           value="{{ old('phone') }}"
                           class="w-full p-3 border rounded @error('phone') border-red-500 @enderror"
                           required>
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'البريد الإلكتروني *' : 'Email *' }}</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email') }}"
                           class="w-full p-3 border rounded @error('email') border-red-500 @enderror"
                           required>
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="location" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الموقع' : 'Location' }}</label>
                        <input type="text" id="location" name="location"
                               value="{{ old('location') }}"
                               class="w-full p-3 border rounded @error('location') border-red-500 @enderror"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'المدينة أو المنطقة' : 'City or Area' }}">
                    @error('location')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="job" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الوظيفة' : 'Job' }}</label>
                        <input type="text" id="job" name="job"
                               value="{{ old('job') }}"
                               class="w-full p-3 border rounded @error('job') border-red-500 @enderror"
                               placeholder="{{ app()->getLocale() === 'ar' ? 'المهنة' : 'Occupation' }}">
                    @error('job')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="photos" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الصور (اختياري)' : 'Photos (Optional)' }}</label>
                    <input type="file" id="photos" name="photos[]"
                           class="w-full p-3 border rounded @error('photos') border-red-500 @enderror"
                           multiple accept="image/*">
                        <p class="text-sm text-gray-600 mt-1">{{ app()->getLocale() === 'ar' ? 'يمكنك رفع عدة صور (2MB لكل صورة كحد أقصى)' : 'You can upload multiple images (max 2MB each)' }}</p>
                    @error('photos')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="flex items-center">
                        <input type="checkbox" name="terms_accepted" value="1"
                               class="mr-2 @error('terms_accepted') border-red-500 @enderror"
                               required>
                         <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" class="attention" viewBox="0 0 512 512"><path fill="#E26A18" d="M459.15 269.75a133.197 133.197 0 0 1-55.862 179.975l-42.782 22.541-10.52 5.533a71.277 71.277 0 0 1-62.966 1.685l-167.077-71.38 15.733-46.676 99.363 19.194-51.458-97.78-82.843-157.411 40.357-21.232 82.844 157.457 19.934-10.485-36.521-69.445 40.335-21.22 36.52 69.445 19.935-10.485-28.2-53.598 40.358-21.232 28.2 53.598 19.945-10.576-19.354-36.886 40.346-21.174 19.354 36.885 54.348 103.301zM73.268 146.674a60.03 60.03 0 0 1 42.361-102.459 60.098 60.098 0 0 1 56.58 80.169l10.588 20.013A78.29 78.29 0 0 0 115.708 26a78.233 78.233 0 0 0-5.635 156.262L99.428 162.02a59.688 59.688 0 0 1-26.16-15.346z"/></svg>
                        <span>{!! app()->getLocale() === 'ar' ? 'أوافق على <a href="' . route('terms-sell') . '" target="_blank" class="text-brand-primary hover:underline">الشروط والأحكام</a> *' : 'I accept the <a href="' . route('terms-sell') . '" target="_blank" class="text-brand-primary hover:underline">terms and conditions</a> *' !!}</span>
                    </label>
                    @error('terms_accepted')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <button type="submit"
                            class="w-full bg-brand-primary text-white px-6 py-3 rounded hover:bg-brand-primary/90 font-semibold shadow-brand-glow">
                        {{ app()->getLocale() === 'ar' ? 'إرسال الطلب' : 'Submit Request' }}
                    </button>
                </div>
            </form>

            <!-- Car Acceptance Terms Bubble -->
            <div class="mt-6 flex justify-center">
                <a href="{{ route('terms-sell') }}" target="_blank" class="terms-bubble-small">
                    {{ app()->getLocale() === 'ar' ? 'اضغط علشان تعرف شروط قبول العربيات' : 'Click to know the car acceptance terms' }}
                </a>
            </div>
        </div>
    </div>
@endsection
