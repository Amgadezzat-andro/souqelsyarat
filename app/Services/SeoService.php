<?php

namespace App\Services;

use App\Models\Car;
use App\Models\Brand;
use App\Models\CarModel;
use App\Models\Offer;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cache;

class SeoService
{
    /**
     * Generate meta title for a page
     */
    public static function generateTitle(string $pageTitle, string $siteName = null): string
    {
        $siteName = $siteName ?: __('navigation.site_name');
        return $pageTitle . ' - ' . $siteName;
    }

    /**
     * Generate meta description
     */
    public static function generateDescription(string $description, int $maxLength = 160): string
    {
        return strlen($description) > $maxLength 
            ? substr($description, 0, $maxLength - 3) . '...' 
            : $description;
    }

    /**
     * Get car-specific meta data
     */
    public static function getCarMeta(Car $car): array
    {
        $brand = $car->carModel->brand;
        $model = $car->carModel;
        
        $title = $brand->name . ' ' . $model->name . ' ' . $car->year;
        $description = self::generateDescription(
            "Buy {$brand->name} {$model->name} {$car->year} - {$car->condition} condition, " .
            "{$car->mileage} km, {$car->fuel_type}, {$car->transmission}. " .
            "Best prices for used cars in Egypt. Contact us now!"
        );

        return [
            'title' => self::generateTitle($title),
            'description' => $description,
            'keywords' => "{$brand->name}, {$model->name}, used car, Egypt, {$car->year}, {$car->condition}",
            'image' => $car->primary_image_url,
            'url' => route('cars.show', $car),
            'type' => 'product',
            'price' => $car->price,
            'currency' => 'EGP',
            'availability' => $car->status === 'available' ? 'in_stock' : 'out_of_stock',
            'brand' => $brand->name,
            'model' => $model->name,
            'year' => $car->year,
            'mileage' => $car->mileage,
            'fuel_type' => $car->fuel_type,
            'transmission' => $car->transmission,
            'condition' => $car->condition,
        ];
    }

    /**
     * Get brand-specific meta data
     */
    public static function getBrandMeta(Brand $brand): array
    {
        $carCount = Cache::remember("brand_car_count_{$brand->id}", 300, function() use ($brand) {
            return $brand->carModels()->withCount('cars')->get()->sum('cars_count');
        });

        $title = "{$brand->name} Cars for Sale in Egypt";
        $description = self::generateDescription(
            "Find the best {$brand->name} cars for sale in Egypt. " .
            "Browse {$carCount}+ {$brand->name} vehicles with competitive prices, " .
            "quality inspection, and warranty. Contact us today!"
        );

        return [
            'title' => self::generateTitle($title),
            'description' => $description,
            'keywords' => "{$brand->name} cars, {$brand->name} Egypt, used {$brand->name}, car dealer",
            'url' => route('cars.index', ['brand' => $brand->id]),
        ];
    }

    /**
     * Get homepage meta data
     */
    public static function getHomepageMeta(): array
    {
        $carCount = Cache::remember('total_cars_count', 300, function() {
            return Car::where('status', 'available')->count();
        });

        $brandCount = Cache::remember('total_brands_count', 300, function() {
            return Brand::count();
        });

        $title = __('navigation.site_name') . ' - ' . __('navigation.home');
        $description = self::generateDescription(
            "Egypt's premier used car marketplace. Browse {$carCount}+ quality cars from {$brandCount}+ brands. " .
            "Best prices, full inspection, warranty, and financing options. Buy or sell your car today!"
        );

        return [
            'title' => $title,
            'description' => $description,
            'keywords' => 'used cars Egypt, car dealer, buy car, sell car, car financing, car warranty',
            'url' => route('home'),
            'type' => 'website',
        ];
    }

    /**
     * Get cars listing meta data
     */
    public static function getCarsListingMeta(array $filters = []): array
    {
        $title = 'Used Cars for Sale in Egypt';
        $description = 'Browse our extensive collection of quality used cars in Egypt. Best prices, full inspection, and warranty included.';

        if (isset($filters['brand']) && $filters['brand']) {
            $brand = Brand::find($filters['brand']);
            if ($brand) {
                $title = "{$brand->name} Cars for Sale";
                $description = "Find the best {$brand->name} cars for sale in Egypt. Quality vehicles with competitive prices.";
            }
        }

        if (isset($filters['condition']) && $filters['condition']) {
            $condition = ucfirst($filters['condition']);
            $title = "{$condition} Cars for Sale";
            $description = "Browse {$condition} condition cars for sale in Egypt. Quality inspection and warranty included.";
        }

        return [
            'title' => self::generateTitle($title),
            'description' => self::generateDescription($description),
            'keywords' => 'used cars Egypt, car dealer, quality cars, car inspection',
            'url' => route('cars.index', $filters),
        ];
    }

    /**
     * Get offer-specific meta data
     */
    public static function getOfferMeta(Offer $offer): array
    {
        $title = "Special Offer: {$offer->title}";
        $description = self::generateDescription($offer->description);

        return [
            'title' => self::generateTitle($title),
            'description' => $description,
            'keywords' => 'car offer, special deal, car promotion, Egypt',
            'url' => route('offers.index'),
            'type' => 'article',
            'published_time' => $offer->created_at->toISOString(),
            'expires_time' => $offer->valid_until ? $offer->valid_until->toISOString() : null,
        ];
    }

    /**
     * Generate structured data for a car
     */
    public static function generateCarStructuredData(Car $car): array
    {
        $brand = $car->carModel->brand;
        $model = $car->carModel;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Car',
            'name' => "{$brand->name} {$model->name} {$car->year}",
            'description' => "{$car->condition} condition {$brand->name} {$model->name} {$car->year}",
            'brand' => [
                '@type' => 'Brand',
                'name' => $brand->name
            ],
            'model' => $model->name,
            'vehicleModelDate' => $car->year,
            'mileageFromOdometer' => [
                '@type' => 'QuantitativeValue',
                'value' => $car->mileage,
                'unitCode' => 'KMT'
            ],
            'fuelType' => $car->fuel_type,
            'vehicleTransmission' => $car->transmission,
            'vehicleCondition' => $car->condition,
            'color' => $car->color,
            'offers' => [
                '@type' => 'Offer',
                'price' => $car->price,
                'priceCurrency' => 'EGP',
                'availability' => $car->status === 'available' ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
                'seller' => [
                    '@type' => 'Organization',
                    'name' => __('navigation.site_name'),
                    'url' => route('home')
                ]
            ],
            'image' => $car->primary_image_url,
            'url' => route('cars.show', $car)
        ];
    }

    /**
     * Generate structured data for the business
     */
    public static function generateBusinessStructuredData(): array
    {
        $phone = \App\Models\Setting::get('contact_phone');
        $email = \App\Models\Setting::get('contact_email');
        $location = \App\Models\Setting::get('contact_location');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'AutoDealer',
            'name' => __('navigation.site_name'),
            'description' => "Egypt's premier used car marketplace with quality inspection and warranty",
            'url' => route('home'),
            'telephone' => $phone,
            'email' => $email,
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $location,
                'addressCountry' => 'EG'
            ],
            'openingHours' => 'Mo-Sa 09:00-18:00',
            'priceRange' => '$$',
            'paymentAccepted' => ['Cash', 'Credit Card', 'Bank Transfer'],
            'currenciesAccepted' => 'EGP',
            'areaServed' => 'Egypt'
        ];
    }

    /**
     * Generate breadcrumb structured data
     */
    public static function generateBreadcrumbStructuredData(array $items): array
    {
        $breadcrumbList = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => []
        ];

        foreach ($items as $index => $item) {
            $breadcrumbList['itemListElement'][] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'] ?? null
            ];
        }

        return $breadcrumbList;
    }
}
