<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Car;
use App\Models\Offer;
use App\Models\Banner;
use Illuminate\Support\Facades\Cache;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessageReceived;
use Illuminate\Support\Facades\Log;
use App\Services\SeoService;

class PageController extends Controller
{
    public function home()
    {
        $featuredCars = Cache::remember('home:featured_cars', 300, function() {
            return Car::with(['carModel.brand','primaryImage'])
                ->whereIn('status',[ 'hot','new'])
                ->latest()->take(6)->get();
        });

        $latestCars = Cache::remember('home:latest_cars', 300, function() {
            return Car::with(['carModel.brand','primaryImage'])
                ->latest()->take(8)->get();
        });

        $latestOffers = Cache::remember('home:latest_offers', 300, function() {
            return Offer::latest()->take(3)->get();
        });

        $banners =// Cache::remember('home:banners', 300, function() {
             Banner::active()->ordered()->get();
        // });

        // Split banners by where they render on the homepage
        $sliderBanners = $banners->where('category', Banner::CATEGORY_SLIDER)->values();
        $underBanners = $banners->where('category', Banner::CATEGORY_UNDER_SLIDER)->values();

        // SEO Data
        $seoData = SeoService::getHomepageMeta();
        $seoData['structured_data'] = SeoService::generateBusinessStructuredData();

        return view('pages.home', [
            'featuredCars' => $featuredCars,
            'latestCars' => $latestCars,
            'latestOffers' => $latestOffers,
            // 'banners' => $banners,
            'sliderBanners' => $sliderBanners,
            'underBanners' => $underBanners,
            'seoTitle' => $seoData['title'],
            'seoDescription' => $seoData['description'],
            'seoKeywords' => $seoData['keywords'],
            'seoUrl' => $seoData['url'],
            'seoType' => $seoData['type'],
            'seoStructuredData' => $seoData['structured_data'],
        ]);
    }

    public function about()
    {
        return view('pages.about');
    }



    public function contact()
    {
        // Preload frequently used contact settings (optional; Blade also fetches directly)
        $contact = [
            'phone' => \App\Models\Setting::get('contact_phone'),
            'hotline' => \App\Models\Setting::get('contact_hotline'),
            'email' => \App\Models\Setting::get('contact_email'),
            'whatsapp' => \App\Models\Setting::get('whatsapp_number'),
            'location_ar' => \App\Models\Setting::get('contact_location_ar'),
            'location_en' => \App\Models\Setting::get('contact_location_en'),
            'location_fallback' => \App\Models\Setting::get('contact_location'),
            'working_hours_weekdays' => \App\Models\Setting::get('working_hours_weekdays', '9:00 AM - 9:00 PM'),
            'working_hours_friday' => \App\Models\Setting::get('working_hours_friday', __('pages.closed')),
        ];
        return view('pages.contact', compact('contact'));
    }

    public function submitContact(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'nullable|email|max:150',
            'phone' => 'nullable|string|max:50',
            'subject' => 'nullable|string|max:150',
            'message' => 'required|string|max:5000',
        ]);

        $data['ip_address'] = $request->ip();
        $data['user_agent'] = substr($request->userAgent() ?? '',0,500);

        ContactMessage::create($data);

        // Determine recipient (setting contact_email, fallback to app mail from)
        $recipient = \App\Models\Setting::get('contact_email') ?: config('mail.from.address');
        if ($recipient) {
            try {
                Mail::to($recipient)->queue(new ContactMessageReceived(ContactMessage::latest()->first()));
            } catch (\Throwable $e) {
                // Silently fail to avoid user-facing error; could log if desired
                Log::warning('Failed to queue contact message email: '.$e->getMessage());
            }
        }

        return redirect()->route('contact')->with('success', __('pages.contact_thanks'));
    }

    public function map()
    {
        return view('pages.map');
    }

    public function buyTerms()
    {
        return view('pages.terms-buy');
    }

    public function sellTerms()
    {
        return view('pages.terms-sell');
    }

    public function privacyPolicy()
    {
        return view('pages.privacy-policy');
    }
}
