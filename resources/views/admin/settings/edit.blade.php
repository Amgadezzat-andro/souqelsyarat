@extends('layouts.admin')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
<div class="max-w-4xl">
    <div class="bg-white rounded-lg shadow p-6">
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="space-y-8">
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Contact Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_phone">Contact Phone</label>
                            <input type="text" id="contact_phone" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                            @error('contact_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_hotline">Hotline</label>
                            <input type="text" id="contact_hotline" name="contact_hotline" value="{{ old('contact_hotline', $settings['contact_hotline']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="e.g. 17508">
                            @error('contact_hotline')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_email">Contact Email</label>
                            <input type="email" id="contact_email" name="contact_email" value="{{ old('contact_email', $settings['contact_email']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                            @error('contact_email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-3 grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_location">Legacy / Fallback Location</label>
                                <input type="text" id="contact_location" name="contact_location" value="{{ old('contact_location', $settings['contact_location']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="Fallback value">
                                @error('contact_location')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_location_ar">Location (Arabic)</label>
                                <input type="text" id="contact_location_ar" name="contact_location_ar" value="{{ old('contact_location_ar', $settings['contact_location_ar']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="سوق السيارات – المعادي ...">
                                @error('contact_location_ar')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="md:col-span-1">
                                <label class="block text-sm font-medium text-gray-700 mb-2" for="contact_location_en">Location (English)</label>
                                <input type="text" id="contact_location_en" name="contact_location_en" value="{{ old('contact_location_en', $settings['contact_location_en']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="Car Market – Maadi ...">
                                @error('contact_location_en')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </section>
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Working Hours</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="working_hours_weekdays">Sat - Thu Hours</label>
                            <input type="text" id="working_hours_weekdays" name="working_hours_weekdays" value="{{ old('working_hours_weekdays', $settings['working_hours_weekdays']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="9:00 AM - 9:00 PM">
                            @error('working_hours_weekdays')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="working_hours_friday">Friday Hours</label>
                            <input type="text" id="working_hours_friday" name="working_hours_friday" value="{{ old('working_hours_friday', $settings['working_hours_friday']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary" placeholder="Closed">
                            @error('working_hours_friday')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Image Optimization</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="watermark_text">Watermark Text</label>
                            <input type="text" id="watermark_text" name="watermark_text" value="{{ old('watermark_text', $settings['watermark_text'] ?? '') }}" placeholder="e.g. Souq El Sayarat" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                            <p class="mt-1 text-xs text-gray-500">Leave empty to disable watermark.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="image_max_width">Max Width (px)</label>
                            <input type="number" id="image_max_width" name="image_max_width" value="{{ old('image_max_width', $settings['image_max_width'] ?? 1600) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="image_quality">Quality (%)</label>
                            <input type="number" id="image_quality" name="image_quality" min="40" max="100" value="{{ old('image_quality', $settings['image_quality'] ?? 75) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                        </div>
                    </div>
                    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="watermark_image">Watermark Image</label>
                            <input type="file" id="watermark_image" name="watermark_image" accept="image/*" class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer focus:outline-none focus:ring-brand-primary focus:border-brand-primary">
                            <p class="mt-1 text-xs text-gray-500">PNG with transparency recommended. Max 1MB.</p>
                            @error('watermark_image')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-1">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Current Watermark</label>
                            @if(!empty($settings['watermark_image_path']))
                                <div class="relative inline-block">
                                    <img src="{{ asset('storage/'.$settings['watermark_image_path']) }}" class="max-h-24 rounded border bg-white p-2" alt="Watermark preview">
                                </div>
                            @else
                                <p class="text-xs text-gray-500">No watermark image uploaded.</p>
                            @endif
                        </div>
                        <div class="md:col-span-1 flex items-end">
                            @if(!empty($settings['watermark_image_path']))
                                <label class="inline-flex items-center space-x-2">
                                    <input type="checkbox" name="remove_watermark_image" value="1" class="h-4 w-4 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                                    <span class="text-sm text-gray-700">Remove watermark image</span>
                                </label>
                            @endif
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-gray-500">If a watermark image is present it takes precedence over text.</p>
                </section>
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Installment Calculator - Interest Rates</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Interest Rates (%)</label>
                            <p class="text-xs text-gray-500 mb-3">Add interest rates that will appear in the installment calculator dropdown. Click "Add Rate" to add more values.</p>
                            
                            <!-- Hidden input to store all rates as JSON -->
                            <input type="hidden" id="installment_interest_rates" name="installment_interest_rates" value="">
                            
                            <!-- Dynamic rates list -->
                            <div id="rates-container" class="space-y-2 mb-4">
                                @php
                                    $rates = old('rates_list', $settings['installment_interest_rates'] ?? [15.5, 16, 16.5, 17, 17.5, 18, 18.5, 19, 19.5, 20]);
                                    if (is_string($rates)) {
                                        $rates = json_decode($rates, true) ?? [];
                                    }
                                @endphp
                                @foreach($rates as $index => $rate)
                                    <div class="rate-item flex items-center gap-2">
                                        <input type="number" 
                                               step="0.1" 
                                               min="0" 
                                               max="100" 
                                               value="{{ $rate }}" 
                                               class="rate-input w-32 px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary"
                                               placeholder="e.g. 15.5">
                                        <span class="text-gray-500">%</span>
                                        <button type="button" 
                                                onclick="removeRate(this)" 
                                                class="remove-rate-btn px-3 py-2 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition">
                                            Remove
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            
                            <!-- Add new rate button -->
                            <button type="button" 
                                    onclick="addRate()" 
                                    class="px-4 py-2 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 transition">
                                + Add Rate
                            </button>
                            
                            @error('installment_interest_rates')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
                
                <script>
                    // Update hidden input before form submit
                    function updateRatesInput() {
                        const inputs = document.querySelectorAll('.rate-input');
                        const rates = Array.from(inputs)
                            .map(input => parseFloat(input.value))
                            .filter(rate => !isNaN(rate) && rate >= 0 && rate <= 100);
                        rates.sort((a, b) => a - b);
                        document.getElementById('installment_interest_rates').value = JSON.stringify(rates);
                    }
                    
                    // Add new rate input
                    function addRate() {
                        const container = document.getElementById('rates-container');
                        const newItem = document.createElement('div');
                        newItem.className = 'rate-item flex items-center gap-2';
                        newItem.innerHTML = `
                            <input type="number" 
                                   step="0.1" 
                                   min="0" 
                                   max="100" 
                                   value="" 
                                   class="rate-input w-32 px-3 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary"
                                   placeholder="e.g. 15.5"
                                   oninput="updateRatesInput()">
                            <span class="text-gray-500">%</span>
                            <button type="button" 
                                    onclick="removeRate(this)" 
                                    class="remove-rate-btn px-3 py-2 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition">
                                Remove
                            </button>
                        `;
                        container.appendChild(newItem);
                        updateRatesInput();
                    }
                    
                    // Remove rate input
                    function removeRate(btn) {
                        const container = document.getElementById('rates-container');
                        if (container.children.length > 1) {
                            btn.closest('.rate-item').remove();
                            updateRatesInput();
                        } else {
                            alert('You must have at least one interest rate.');
                        }
                    }
                    
                    // Initialize and update on input change
                    document.addEventListener('DOMContentLoaded', function() {
                        const inputs = document.querySelectorAll('.rate-input');
                        inputs.forEach(input => {
                            input.addEventListener('input', updateRatesInput);
                        });
                        updateRatesInput();
                        
                        // Update before form submit
                        document.querySelector('form').addEventListener('submit', function(e) {
                            updateRatesInput();
                        });
                    });
                </script>
                <section>
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">WhatsApp & Locale</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="whatsapp_number">WhatsApp Number</label>
                            <input type="text" id="whatsapp_number" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number']) }}" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                            @error('whatsapp_number')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2" for="default_locale">Default Locale</label>
                            <select id="default_locale" name="default_locale" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-brand-primary focus:border-brand-primary">
                                <option value="ar" {{ old('default_locale', $settings['default_locale']) == 'ar' ? 'selected' : '' }}>Arabic (ar)</option>
                                <option value="en" {{ old('default_locale', $settings['default_locale']) == 'en' ? 'selected' : '' }}>English (en)</option>
                            </select>
                            @error('default_locale')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div class="mt-6">
                        <label class="inline-flex items-center space-x-2">
                            <input type="checkbox" name="show_whatsapp_button" value="1" {{ old('show_whatsapp_button', $settings['show_whatsapp_button']) ? 'checked' : '' }} class="h-4 w-4 text-brand-primary border-gray-300 rounded focus:ring-brand-primary">
                            <span class="text-sm text-gray-700">Show floating WhatsApp quick-contact button</span>
                        </label>
                    </div>
                </section>
                <div class="flex items-center justify-end space-x-3">
                    <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">Cancel</a>
                    <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-brand-primary rounded-lg hover:bg-brand-primary/90 shadow-brand-glow">Save Settings</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
