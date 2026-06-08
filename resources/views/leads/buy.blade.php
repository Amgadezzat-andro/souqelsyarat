@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'أريد شراء سيارة' : 'Buy a Car')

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

        @if(app()->getLocale() === 'ar')
        /* Arabic-only adjustments: align select background/icon to the left */
        select {
            background-position: left 0.5rem center;
            background-repeat: no-repeat;
            padding-left: 2.25rem;
        }
        @endif
    </style>
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'أريد شراء سيارة' : 'I Want to Buy a Car' }}</h1>

            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('buy.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="brand_id" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الماركة *' : 'Brand *' }}</label>
                        <select id="brand_id" name="brand_id" class="w-full p-3 border rounded @error('brand_id') border-red-500 @enderror" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الماركة' : 'Select Brand' }}</option>
                            @foreach($brands as $brand)
                                <option value="{{ $brand->id }}" @selected(old('brand_id')==$brand->id)>{{ $brand->name }}</option>
                            @endforeach
                        </select>
                        @error('brand_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="car_model_id" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الموديل *' : 'Model *' }}</label>
                        <select id="car_model_id" name="car_model_id" class="w-full p-3 border rounded @error('car_model_id') border-red-500 @enderror" required>
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر الموديل' : 'Select Model' }}</option>
                        </select>
                        @error('car_model_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="year" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'السنة' : 'Year' }}</label>
                        <select id="year" name="year" class="w-full p-3 border rounded @error('year') border-red-500 @enderror">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'أي' : 'Any' }}</option>
                            @foreach($years as $yr)
                                <option value="{{ $yr }}" @selected(old('year')==$yr)>{{ $yr }}</option>
                            @endforeach
                        </select>
                        @error('year')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label for="condition" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الحالة' : 'Condition' }}</label>
                        <select id="condition" name="condition" class="w-full p-3 border rounded @error('condition') border-red-500 @enderror">
                            <option value="">{{ app()->getLocale() === 'ar' ? 'اختر' : 'Select' }}</option>
                            @foreach(['new'=>'new','used'=>'used','certified'=>'certified'] as $val)
                                @php
                                    $labels = [
                                        'new' => app()->getLocale() === 'ar' ? 'جديدة' : 'New',
                                        'used' => app()->getLocale() === 'ar' ? 'مستعملة' : 'Used',
                                        'certified' => app()->getLocale() === 'ar' ? 'معتمدة' : 'Certified',
                                    ];
                                @endphp
                                <option value="{{ $val }}" @selected(old('condition')==$val)>{{ $labels[$val] }}</option>
                            @endforeach
                        </select>
                        @error('condition')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="budget" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'الميزانية (جنيه)' : 'Budget (EGP)' }}</label>
                        <input type="number" id="budget" name="budget" value="{{ old('budget') }}" class="w-full p-3 border rounded @error('budget') border-red-500 @enderror" min="0" step="0.01">
                        @error('budget')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="message" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'ملاحظات' : 'Notes' }}</label>
                        <textarea id="message" name="message" rows="1" class="w-full p-3 border rounded @error('message') border-red-500 @enderror" placeholder="{{ app()->getLocale() === 'ar' ? 'التفضيلات، الميزات، اللون...' : 'Preferences, features, color...' }}">{{ old('message') }}</textarea>
                        @error('message')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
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
                    <label class="flex items-center">
                           <input type="checkbox" name="terms_accepted" value="1"
                               class="mr-2 @error('terms_accepted') border-red-500 @enderror"
                               required>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20px" height="20px" class="attention" viewBox="0 0 512 512"><path fill="#E26A18" d="M459.15 269.75a133.197 133.197 0 0 1-55.862 179.975l-42.782 22.541-10.52 5.533a71.277 71.277 0 0 1-62.966 1.685l-167.077-71.38 15.733-46.676 99.363 19.194-51.458-97.78-82.843-157.411 40.357-21.232 82.844 157.457 19.934-10.485-36.521-69.445 40.335-21.22 36.52 69.445 19.935-10.485-28.2-53.598 40.358-21.232 28.2 53.598 19.945-10.576-19.354-36.886 40.346-21.174 19.354 36.885 54.348 103.301zM73.268 146.674a60.03 60.03 0 0 1 42.361-102.459 60.098 60.098 0 0 1 56.58 80.169l10.588 20.013A78.29 78.29 0 0 0 115.708 26a78.233 78.233 0 0 0-5.635 156.262L99.428 162.02a59.688 59.688 0 0 1-26.16-15.346z"/></svg>
                        <span>{!! app()->getLocale() === 'ar' ? 'أوافق على <a href="' . route('terms-buy') . '" target="_blank" class="text-brand-primary hover:underline">الشروط والأحكام</a> *' : 'I accept the <a href="' . route('terms-buy') . '" target="_blank" class="text-brand-primary hover:underline">terms and conditions</a> *' !!}</span>
                    </label>

                    @error('terms_accepted')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                        <button type="submit"
                            class="w-full scroll-animate bg-brand-primary text-white px-6 py-3 rounded hover:bg-brand-primary/90 font-semibold shadow-brand-glow">
                            {{ app()->getLocale() === 'ar' ? 'إرسال الطلب' : 'Submit Request' }}
                        </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function(){
        const brandSelect = document.getElementById('brand_id');
        const modelSelect = document.getElementById('car_model_id');
        // Precomputed in controller as $brandData to keep Blade simple (prevents bracket parse errors)
        const brands = @json($brandData);
        function populateModels(){
            const val = brandSelect.value;
            modelSelect.innerHTML = '<option value="">' + ({{ json_encode(app()->getLocale() === 'ar' ? 'اختر الموديل' : 'Select Model') }}) + '</option>';
            if(!val) return;
            const brand = brands.find(b=>String(b.id)===String(val));
            if(!brand) return;
            brand.models.sort((a,b)=>a.name.localeCompare(b.name)).forEach(m=>{
                const opt = document.createElement('option');
                opt.value = m.id; opt.textContent = m.name;
                if(String({{ json_encode(old('car_model_id')) }})===String(m.id)) opt.selected = true;
                modelSelect.appendChild(opt);
            });
        }
        brandSelect.addEventListener('change', populateModels);
        populateModels();
    })();
</script>
@endpush
