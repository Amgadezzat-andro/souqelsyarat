<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Brand;
use App\Models\Offer;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = Cache::remember('sitemap_index', 3600, function() {
            $baseUrl = config('app.url');
            $lastmod = now()->format('Y-m-d\TH:i:s\Z');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            // Static pages sitemap
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $baseUrl . '/sitemap-static.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";
            
            // Cars sitemap
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $baseUrl . '/sitemap-cars.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";
            
            // Brands sitemap
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $baseUrl . '/sitemap-brands.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";
            
            // Offers sitemap
            $xml .= '<sitemap>' . "\n";
            $xml .= '<loc>' . $baseUrl . '/sitemap-offers.xml</loc>' . "\n";
            $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
            $xml .= '</sitemap>' . "\n";
            
            $xml .= '</sitemapindex>';
            
            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8'
        ]);
    }

    public function static()
    {
        $sitemap = Cache::remember('sitemap_static', 3600, function() {
            $baseUrl = config('app.url');
            $lastmod = now()->format('Y-m-d\TH:i:s\Z');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . "\n";
            
            // Static pages
            $staticPages = [
                ['url' => route('home'), 'priority' => '1.0', 'changefreq' => 'daily'],
                ['url' => route('cars.index'), 'priority' => '0.9', 'changefreq' => 'daily'],
                ['url' => route('buy.form'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['url' => route('sell.form'), 'priority' => '0.8', 'changefreq' => 'weekly'],
                ['url' => route('offers.index'), 'priority' => '0.7', 'changefreq' => 'daily'],
                ['url' => route('about'), 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['url' => route('contact'), 'priority' => '0.6', 'changefreq' => 'monthly'],
                ['url' => route('map'), 'priority' => '0.5', 'changefreq' => 'monthly'],
                ['url' => route('installment.calculator'), 'priority' => '0.7', 'changefreq' => 'monthly'],
                ['url' => route('terms-buy'), 'priority' => '0.4', 'changefreq' => 'yearly'],
                ['url' => route('terms-sell'), 'priority' => '0.4', 'changefreq' => 'yearly'],
                ['url' => route('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly'],
            ];
            
            foreach ($staticPages as $page) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . $page['url'] . '</loc>' . "\n";
                $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
                $xml .= '<changefreq>' . $page['changefreq'] . '</changefreq>' . "\n";
                $xml .= '<priority>' . $page['priority'] . '</priority>' . "\n";
                
                // Add alternate language versions
                $xml .= '<xhtml:link rel="alternate" hreflang="ar" href="' . route('lang.switch', ['locale' => 'ar']) . '?redirect=' . urlencode($page['url']) . '" />' . "\n";
                $xml .= '<xhtml:link rel="alternate" hreflang="en" href="' . route('lang.switch', ['locale' => 'en']) . '?redirect=' . urlencode($page['url']) . '" />' . "\n";
                $xml .= '<xhtml:link rel="alternate" hreflang="x-default" href="' . $page['url'] . '" />' . "\n";
                
                $xml .= '</url>' . "\n";
            }
            
            $xml .= '</urlset>';
            
            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8'
        ]);
    }

    public function cars()
    {
        $sitemap = Cache::remember('sitemap_cars', 1800, function() {
            $baseUrl = config('app.url');
            $lastmod = now()->format('Y-m-d\TH:i:s\Z');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            // Get all available cars
            $cars = Car::with(['carModel.brand'])
                ->where('status', 'available')
                ->orderBy('updated_at', 'desc')
                ->get();
            
            foreach ($cars as $car) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . route('cars.show', $car) . '</loc>' . "\n";
                $xml .= '<lastmod>' . $car->updated_at->format('Y-m-d\TH:i:s\Z') . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.8</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }
            
            $xml .= '</urlset>';
            
            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8'
        ]);
    }

    public function brands()
    {
        $sitemap = Cache::remember('sitemap_brands', 3600, function() {
            $baseUrl = config('app.url');
            $lastmod = now()->format('Y-m-d\TH:i:s\Z');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            // Get all brands with cars
            $brands = Brand::whereHas('carModels.cars', function($query) {
                $query->where('status', 'available');
            })->get();
            
            foreach ($brands as $brand) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . route('cars.index', ['brand' => $brand->id]) . '</loc>' . "\n";
                $xml .= '<lastmod>' . $lastmod . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.7</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }
            
            $xml .= '</urlset>';
            
            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8'
        ]);
    }

    public function offers()
    {
        $sitemap = Cache::remember('sitemap_offers', 1800, function() {
            $baseUrl = config('app.url');
            $lastmod = now()->format('Y-m-d\TH:i:s\Z');
            
            $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
            $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
            
            // Get all active offers
            $offers = Offer::where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('valid_until')
                          ->orWhere('valid_until', '>', now());
                })
                ->orderBy('updated_at', 'desc')
                ->get();
            
            foreach ($offers as $offer) {
                $xml .= '<url>' . "\n";
                $xml .= '<loc>' . route('offers.index') . '#offer-' . $offer->id . '</loc>' . "\n";
                $xml .= '<lastmod>' . $offer->updated_at->format('Y-m-d\TH:i:s\Z') . '</lastmod>' . "\n";
                $xml .= '<changefreq>weekly</changefreq>' . "\n";
                $xml .= '<priority>0.6</priority>' . "\n";
                $xml .= '</url>' . "\n";
            }
            
            $xml .= '</urlset>';
            
            return $xml;
        });

        return response($sitemap, 200, [
            'Content-Type' => 'application/xml; charset=utf-8'
        ]);
    }
}
