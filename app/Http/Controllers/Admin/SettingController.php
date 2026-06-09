<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:settings.view', only: ['edit']),
            new Middleware('permission:settings.manage', only: ['update']),
        ];
    }

    public function edit()
    {
        $settings = [
            'contact_phone' => Setting::get('contact_phone'),
            'contact_hotline' => Setting::get('contact_hotline'),
            'contact_email' => Setting::get('contact_email'),
            'whatsapp_number' => Setting::get('whatsapp_number'),
            'contact_location' => Setting::get('contact_location'),
            'contact_location_ar' => Setting::get('contact_location_ar'),
            'contact_location_en' => Setting::get('contact_location_en'),
            'default_locale' => Setting::get('default_locale', 'ar'),
            'show_whatsapp_button' => Setting::get('show_whatsapp_button', true),
            'watermark_text' => Setting::get('watermark_text'),
            'image_max_width' => Setting::get('image_max_width', 1600),
            'image_quality' => Setting::get('image_quality', 75),
            'watermark_image_path' => Setting::get('watermark_image_path'),
            'working_hours_weekdays' => Setting::get('working_hours_weekdays', '9:00 AM - 9:00 PM'),
            'working_hours_friday' => Setting::get('working_hours_friday', __('pages.closed')),
            'installment_interest_rates' => Setting::get('installment_interest_rates', [15.5, 16, 16.5, 17, 17.5, 18, 18.5, 19, 19.5, 20]),
        ];
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'contact_phone' => 'nullable|string|max:50',
            'contact_hotline' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email|max:120',
            'whatsapp_number' => 'nullable|string|max:50',
            'contact_location' => 'nullable|string|max:255',
            'contact_location_ar' => 'nullable|string|max:255',
            'contact_location_en' => 'nullable|string|max:255',
            'default_locale' => 'required|in:en,ar',
            'show_whatsapp_button' => 'sometimes|boolean',
            'watermark_text' => 'nullable|string|max:120',
            'image_max_width' => 'nullable|integer|min:400|max:4000',
            'image_quality' => 'nullable|integer|min:40|max:100',
            'watermark_image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:1024',
            'remove_watermark_image' => 'sometimes|boolean',
            'working_hours_weekdays' => 'nullable|string|max:120',
            'working_hours_friday' => 'nullable|string|max:120',
            'installment_interest_rates' => 'nullable|string|json',
        ]);

        $before = [
            'contact_phone' => Setting::get('contact_phone'),
            'contact_hotline' => Setting::get('contact_hotline'),
            'contact_email' => Setting::get('contact_email'),
            'whatsapp_number' => Setting::get('whatsapp_number'),
            'contact_location' => Setting::get('contact_location'),
            'contact_location_ar' => Setting::get('contact_location_ar'),
            'contact_location_en' => Setting::get('contact_location_en'),
            'default_locale' => Setting::get('default_locale'),
            'show_whatsapp_button' => Setting::get('show_whatsapp_button'),
            'working_hours_weekdays' => Setting::get('working_hours_weekdays'),
            'working_hours_friday' => Setting::get('working_hours_friday'),
        ];

        Setting::set('contact_phone', $data['contact_phone'] ?? null);
    Setting::set('contact_hotline', $data['contact_hotline'] ?? null);
        Setting::set('contact_email', $data['contact_email'] ?? null);
        Setting::set('whatsapp_number', $data['whatsapp_number'] ?? null);
    Setting::set('contact_location', $data['contact_location'] ?? null);
        Setting::set('contact_location_ar', $data['contact_location_ar'] ?? null);
        Setting::set('contact_location_en', $data['contact_location_en'] ?? null);
        Setting::set('default_locale', $data['default_locale']);
        Setting::set('show_whatsapp_button', isset($data['show_whatsapp_button']) ? ($data['show_whatsapp_button'] ? '1':'0') : '0', 'boolean');
    Setting::set('watermark_text', $data['watermark_text'] ?? null);
    Setting::set('image_max_width', (string)($data['image_max_width'] ?? 1600));
    Setting::set('image_quality', (string)($data['image_quality'] ?? 75));
        Setting::set('working_hours_weekdays', $data['working_hours_weekdays'] ?? '9:00 AM - 9:00 PM');
        Setting::set('working_hours_friday', $data['working_hours_friday'] ?? __('pages.closed'));
        
        // حفظ نسب الفائدة
        if (isset($data['installment_interest_rates']) && !empty($data['installment_interest_rates'])) {
            $rates = json_decode($data['installment_interest_rates'], true);
            if (is_array($rates)) {
                // التحقق من صحة الأرقام
                $rates = array_filter($rates, function($rate) {
                    return is_numeric($rate) && $rate >= 0 && $rate <= 100;
                });
                $rates = array_map('floatval', $rates);
                $rates = array_unique($rates); // إزالة التكرار
                sort($rates);
                Setting::set('installment_interest_rates', $rates, 'json', 'installment');
            }
        }

        // Watermark image handling
        if ($request->boolean('remove_watermark_image')) {
            $current = Setting::get('watermark_image_path');
            if ($current) {
                Storage::disk('public')->delete($current);
            }
            Setting::set('watermark_image_path', null);
        } elseif ($request->hasFile('watermark_image')) {
            $file = $request->file('watermark_image');
            $filename = 'watermark-'.uniqid().'.'.$file->getClientOriginalExtension();
            $path = $file->storeAs('branding', $filename, 'public');
            Setting::set('watermark_image_path', $path);
        }

        $after = [
            'contact_phone' => Setting::get('contact_phone'),
            'contact_hotline' => Setting::get('contact_hotline'),
            'contact_email' => Setting::get('contact_email'),
            'whatsapp_number' => Setting::get('whatsapp_number'),
            'contact_location' => Setting::get('contact_location'),
            'contact_location_ar' => Setting::get('contact_location_ar'),
            'contact_location_en' => Setting::get('contact_location_en'),
            'default_locale' => Setting::get('default_locale'),
            'show_whatsapp_button' => Setting::get('show_whatsapp_button'),
            'working_hours_weekdays' => Setting::get('working_hours_weekdays'),
            'working_hours_friday' => Setting::get('working_hours_friday'),
        ];
        ActivityLogger::log('settings.updated', null, ['before' => $before, 'after' => $after]);

        return redirect()->route('admin.settings.edit')->with('success','Settings updated.');
    }
}
