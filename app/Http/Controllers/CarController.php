<?php

namespace App\Http\Controllers;

use App\Models\Car;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Http\Request;
use App\Services\SeoService;

class CarController extends Controller
{
    public function index(Request $request)
    {
        // Validate incoming query parameters (they are optional)
        $validated = $request->validate([
            'brand'     => 'nullable|integer|exists:brands,id',
            'model'     => 'nullable|integer|exists:car_models,id',
            'condition' => 'nullable|in:new,used',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'sort_by'   => 'nullable|in:low_to_high,high_to_low',
        ]);

        $query = Car::with(['carModel.brand']);

        // Brand filter
        if (!empty($validated['brand'])) {
            $brandId = $validated['brand'];
            $query->whereHas('carModel.brand', function($q) use ($brandId) {
                $q->where('id', $brandId);
            });
        }

        // Model filter
        if (!empty($validated['model'])) {
            $query->where('car_model_id', $validated['model']);
        }

        // Condition filter
        if (!empty($validated['condition'])) {
            $query->where('condition', $validated['condition']);
        }

        // Price range filters (only if values are present)
        $min = $validated['min_price'] ?? null;
        $max = $validated['max_price'] ?? null;

        // If both provided and reversed, swap them
        if (!is_null($min) && !is_null($max) && $min > $max) {
            [$min, $max] = [$max, $min];
        }

        if (!is_null($min)) {
            $query->where('price', '>=', $min);
        }
        if (!is_null($max)) {
            $query->where('price', '<=', $max);
        }

        // Price sorting
        $sortBy = $validated['sort_by'] ?? null;
        if ($sortBy === 'low_to_high') {
            $query->orderBy('price', 'asc');
        } elseif ($sortBy === 'high_to_low') {
            $query->orderBy('price', 'desc');
        } else {
            // Default sorting (by ID descending for newest first, or you can change this)
            $query->orderBy('id', 'desc');
        }

        $cars = $query->paginate(12)->appends($request->query());
        $brands = Brand::with('carModels')->get();

        // SEO Data
        $seoData = SeoService::getCarsListingMeta($validated);

        return view('cars.index', [
            'cars' => $cars,
            'brands' => $brands,
            'seoTitle' => $seoData['title'],
            'seoDescription' => $seoData['description'],
            'seoKeywords' => $seoData['keywords'],
            'seoUrl' => $seoData['url'],
        ]);
    }

    public function show(Car $car)
    {
        $car->load(['carModel.brand', 'images']);
        // Precompute image data for the view to avoid inline mapping in Blade
        $imageData = $car->images->map(function($img){
            return ['path' => asset('storage/' . $img->path)];
        })->values();

        // Fetch similar cars (same model, excluding current)
        $similarCars = Car::where('car_model_id', $car->car_model_id)
            ->where('id', '!=', $car->id)
            ->with(['carModel.brand', 'images'])
            ->take(4)
            ->get();

        // SEO Data
        $seoData = SeoService::getCarMeta($car);
        $seoData['structured_data'] = SeoService::generateCarStructuredData($car);

        // Breadcrumbs
        $breadcrumbs = SeoService::generateBreadcrumbStructuredData([
            ['name' => __('navigation.home'), 'url' => route('home')],
            ['name' => __('navigation.cars'), 'url' => route('cars.index')],
            ['name' => $car->carModel->brand->name, 'url' => route('cars.index', ['brand' => $car->carModel->brand->id])],
            ['name' => $car->carModel->brand->name . ' ' . $car->carModel->name . ' ' . $car->year, 'url' => null],
        ]);

        return view('cars.show', [
            'car' => $car,
            'imageData' => $imageData,
            'similarCars' => $similarCars,
            'seoTitle' => $seoData['title'],
            'seoDescription' => $seoData['description'],
            'seoKeywords' => $seoData['keywords'],
            'seoImage' => $seoData['image'],
            'seoUrl' => $seoData['url'],
            'seoType' => $seoData['type'],
            'seoPrice' => $seoData['price'],
            'seoCurrency' => $seoData['currency'],
            'seoAvailability' => $seoData['availability'],
            'seoBrand' => $seoData['brand'],
            'seoModel' => $seoData['model'],
            'seoYear' => $seoData['year'],
            'seoMileage' => $seoData['mileage'],
            'seoFuelType' => $seoData['fuel_type'],
            'seoTransmission' => $seoData['transmission'],
            'seoCondition' => $seoData['condition'],
            'seoStructuredData' => $seoData['structured_data'],
            'seoBreadcrumbs' => $breadcrumbs,
        ]);
    }
}
