@extends('layouts.app')

@section('title', app()->getLocale() === 'ar' ? 'حاسبة الأقساط' : 'Installment Calculator')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-3xl mx-auto">
            <h1 class="text-3xl font-bold mb-6">{{ app()->getLocale() === 'ar' ? 'حاسبة الأقساط' : 'Installment Calculator' }}</h1>

            <div class="bg-white rounded-lg shadow-lg p-6">
                <form id="calculatorForm" class="space-y-6">
                    <div>
                        <label for="car_price" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'سعر السيارة (جنيه)' : 'Car Price (EGP) *' }}</label>
                        <input type="number" id="car_price" name="car_price"
                               value="{{ request('car_price', '') }}"
                               class="w-full p-3 border rounded"
                               step="0.01" min="0" required>
                    </div>

                    <div>
                        <label for="down_payment" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'المقدم (جنيه)' : 'Down Payment (EGP) *' }}</label>
                        <input type="number" id="down_payment" name="down_payment"
                               value="0"
                               class="w-full p-3 border rounded"
                               step="0.01" min="0" required>
                    </div>

                    <div>
                        <label for="term_months" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'المدة (بالأشهر)' : 'Term (Months) *' }}</label>
                        <select id="term_months" name="term_months" class="w-full p-3 border rounded" required>
                            <option value="12">{{ app()->getLocale() === 'ar' ? '12 شهر (سنة)' : '12 months (1 year)' }}</option>
                            <option value="24">{{ app()->getLocale() === 'ar' ? '24 شهر (سنتين)' : '24 months (2 years)' }}</option>
                            <option value="36" selected>{{ app()->getLocale() === 'ar' ? '36 شهر (3 سنوات)' : '36 months (3 years)' }}</option>
                            <option value="48">{{ app()->getLocale() === 'ar' ? '48 شهر (4 سنوات)' : '48 months (4 years)' }}</option>
                            <option value="60">{{ app()->getLocale() === 'ar' ? '60 شهر (5 سنوات)' : '60 months (5 years)' }}</option>
                        </select>
                    </div>

                    <div>
                        <label for="interest_rate" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'نسبة الفائدة السنوية (%)' : 'Annual Interest Rate (%) *' }}</label>
                        <select id="interest_rate" name="interest_rate" class="w-full p-3 border rounded" required>
                            @foreach($interestRates as $rate)
                                <option value="{{ $rate }}" {{ $rate == 18 ? 'selected' : '' }}>
                                    {{ number_format($rate, 1) }}%
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="admin_fees" class="block font-semibold mb-2">{{ app()->getLocale() === 'ar' ? 'رسوم إدارية (جنيه)' : 'Admin Fees (EGP)' }}</label>
                        <input type="number" id="admin_fees" name="admin_fees"
                               value="0"
                               class="w-full p-3 border rounded"
                               step="0.01" min="0">
                    </div>

                    <div>
                        <button type="submit"
                                class="w-full bg-brand-primary text-white px-6 py-3 rounded hover:bg-brand-primary/90 font-semibold shadow-brand-glow">
                            {{ app()->getLocale() === 'ar' ? 'احسب' : 'Calculate' }}
                        </button>
                    </div>
                </form>

                <!-- Results -->
                <div id="results" class="mt-8 hidden">
                    <h2 class="text-2xl font-bold mb-4">{{ app()->getLocale() === 'ar' ? 'نتائج الحساب' : 'Calculation Results' }}</h2>
                    <div class="space-y-3 bg-gray-50 p-4 rounded">
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'القسط الشهري:' : 'Monthly Payment:' }}</span>
                            <span id="monthly_payment" class="text-xl font-bold text-brand-primary"></span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'إجمالي المدفوع:' : 'Total Payment:' }}</span>
                            <span id="total_payment" class="text-lg"></span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'إجمالي الفائدة:' : 'Total Interest:' }}</span>
                            <span id="total_interest" class="text-lg"></span>
                        </div>
                        <div class="flex justify-between">
                            <span class="font-semibold">{{ app()->getLocale() === 'ar' ? 'الرسوم الإدارية:' : 'Admin Fees:' }}</span>
                            <span id="admin_fees_display" class="text-lg"></span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-bold mb-3">{{ app()->getLocale() === 'ar' ? 'هل تود هذا الخيار التمويني؟' : 'Interested in this financing option?' }}</h3>
                        <a href="{{ route('buy.form') }}"
                           class="block w-full text-center bg-green-600 text-white px-6 py-3 rounded hover:bg-green-700 font-semibold">
                            {{ app()->getLocale() === 'ar' ? 'اطلب تمويل' : 'Request Financing' }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Calculation Method Explanation in Arabic -->
            <!-- @if(app()->getLocale() === 'ar')
            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <h2 class="text-2xl font-bold mb-6">طريقة حساب الأقساط</h2>
                
                <div class="space-y-6 text-gray-700">
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 1: حساب المبلغ المتبقي</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>المبلغ المتبقي</strong> = سعر السيارة - المقدم
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 2: حساب عدد السنوات</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>عدد السنوات</strong> = عدد الأشهر ÷ 12
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 3: حساب نسبة الفائدة الإجمالية</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>نسبة الفائدة الإجمالية</strong> = نسبة الفائدة السنوية × عدد السنوات
                        </div>
                        <p class="mt-2 text-sm text-gray-600">مثال: إذا كانت نسبة الفائدة السنوية 15.5% والمدة 5 سنوات</p>
                        <div class="bg-white p-3 rounded mt-2 font-mono text-sm">
                            نسبة الفائدة الإجمالية = 15.5% × 5 = 77.5%
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 4: حساب الفائدة</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>الفائدة</strong> = المبلغ المتبقي × نسبة الفائدة الإجمالية
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 5: حساب إجمالي المبلغ</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>إجمالي المبلغ</strong> = المبلغ المتبقي + الفائدة
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="font-bold text-lg mb-3 text-brand-primary">الخطوة 6: حساب القسط الشهري</h3>
                        <div class="bg-white p-4 rounded border-r-4 border-brand-primary font-mono text-lg">
                            <strong>القسط الشهري</strong> = إجمالي المبلغ ÷ عدد الأشهر
                        </div>
                    </div>

                    <div class="bg-blue-50 border-r-4 border-blue-500 p-4 rounded-lg mt-6">
                        <h3 class="font-bold text-lg mb-2 text-blue-700">مثال عملي:</h3>
                        <div class="space-y-2 text-sm">
                            <p><strong>سعر السيارة:</strong> 700,000 جنيه</p>
                            <p><strong>المقدم:</strong> 100,000 جنيه</p>
                            <p><strong>المبلغ المتبقي:</strong> 700,000 - 100,000 = 600,000 جنيه</p>
                            <p><strong>نسبة الفائدة السنوية:</strong> 15.5%</p>
                            <p><strong>المدة:</strong> 60 شهر (5 سنوات)</p>
                            <p class="mt-3"><strong>عدد السنوات:</strong> 60 ÷ 12 = 5 سنوات</p>
                            <p><strong>نسبة الفائدة الإجمالية:</strong> 15.5% × 5 = 77.5%</p>
                            <p><strong>الفائدة:</strong> 600,000 × 77.5% = 465,000 جنيه</p>
                            <p><strong>إجمالي المبلغ:</strong> 600,000 + 465,000 = 1,065,000 جنيه</p>
                            <p class="mt-3 font-bold text-lg"><strong>القسط الشهري:</strong> 1,065,000 ÷ 60 = 17,750 جنيه</p>
                        </div>
                    </div>
                </div>
            </div>
            @endif -->
        </div>
    </div>

    <script>
        document.getElementById('calculatorForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch('{{ route("installment.calculate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(data)
                });

                if (response.ok) {
                    const result = await response.json();

                    document.getElementById('monthly_payment').textContent = 'EGP ' + result.monthly_payment.toLocaleString();
                    document.getElementById('total_payment').textContent = 'EGP ' + result.total_payment.toLocaleString();
                    document.getElementById('total_interest').textContent = 'EGP ' + result.total_interest.toLocaleString();
                    document.getElementById('admin_fees_display').textContent = 'EGP ' + result.admin_fees.toLocaleString();

                    document.getElementById('results').classList.remove('hidden');
                } else {
                    alert('{{ app()->getLocale() === 'ar' ? 'حدث خطأ أثناء حساب القسط. يرجى التحقق من المدخلات.' : 'Error calculating installment. Please check your inputs.' }}');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('{{ app()->getLocale() === 'ar' ? 'حدث خطأ أثناء حساب القسط. حاول مرة أخرى.' : 'Error calculating installment. Please try again.' }}');
            }
        });
    </script>
@endsection
