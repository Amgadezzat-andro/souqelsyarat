<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\CarModel;
use App\Models\Brand;
use App\Models\CarImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Support\ActivityLogger;
use App\Jobs\OptimizeCarImage;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class CarController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:cars.view', only: ['index', 'show']),
            new Middleware('permission:cars.manage', only: ['create', 'store', 'edit', 'update', 'destroy', 'reorderImages', 'regenerateImages']),
        ];
    }

    public function index(Request $request)
    {
        $query = Car::with('carModel.brand');

        // Filter by status
        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        // Filter by condition
        if ($request->has('condition') && $request->condition != '') {
            $query->where('condition', $request->condition);
        }

        $cars = $query->latest()->paginate(20);

        return view('admin.cars.index', compact('cars'));
    }

    public function create()
    {
        $brands = Brand::with('carModels')->orderBy('name')->get();
        return view('admin.cars.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
            'trim' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'mileage' => 'required|integer|min:0',
            'fuel_type' => 'required|string|max:255',
            'transmission' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,used',
            'status' => 'required|in:available,hot,new,sold',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'primary_image' => 'nullable|integer',
        ]);
    $car = Car::create($validated);
    ActivityLogger::log('car.created', $car, ['attributes' => $car->toArray()]);

        if ($request->hasFile('images')) {
            $sort = 0;
            foreach ($request->file('images') as $idx => $file) {
                $storedPath = $file->store('cars/'.$car->id.'/raw', 'public');
                $carImg = CarImage::create([
                    'car_id' => $car->id,
                    'path' => $storedPath, // temporary until optimized job replaces
                    'original_path' => $storedPath,
                    'is_primary' => (string)$request->input('primary_image') === (string)$idx,
                    'sort_order' => $sort++,
                ]);
                OptimizeCarImage::dispatch($carImg->id);
            }
        }

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car created successfully.');
    }

    public function show(Car $car)
    {
        $car->load('carModel.brand', 'images');
        return view('admin.cars.show', compact('car'));
    }

    public function edit(Car $car)
    {
        $brands = Brand::with('carModels')->orderBy('name')->get();
        $car->load('images');
        return view('admin.cars.edit', compact('car', 'brands'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'car_model_id' => 'required|exists:car_models,id',
            'trim' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'mileage' => 'required|integer|min:0',
            'fuel_type' => 'required|string|max:255',
            'transmission' => 'required|string|max:255',
            'color' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'condition' => 'required|in:new,used',
            'status' => 'required|in:available,hot,new,sold',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'primary_image' => 'nullable|integer',
            'remove_images' => 'array',
            'remove_images.*' => 'integer|exists:car_images,id',
        ]);

    $before = $car->getOriginal();
    $car->update($validated);

        // Remove selected images
        if ($request->filled('remove_images')) {
            $imagesToRemove = CarImage::where('car_id', $car->id)
                ->whereIn('id', $request->remove_images)->get();
            foreach ($imagesToRemove as $img) {
                Storage::disk('public')->delete($img->path);
                $img->delete();
            }
        }

        // Handle new uploads
        if ($request->hasFile('images')) {
            $sortBase = (int)CarImage::where('car_id',$car->id)->max('sort_order') + 1;
            foreach ($request->file('images') as $idx => $file) {
                $storedPath = $file->store('cars/'.$car->id.'/raw', 'public');
                $carImg = CarImage::create([
                    'car_id' => $car->id,
                    'path' => $storedPath,
                    'original_path' => $storedPath,
                    'is_primary' => false,
                    'sort_order' => $sortBase + $idx,
                ]);
                OptimizeCarImage::dispatch($carImg->id);
            }
        }

        // Update primary image flag
        if ($request->has('primary_image')) {
            CarImage::where('car_id',$car->id)->update(['is_primary' => false]);
            $primary = CarImage::where('car_id',$car->id)
                ->when(is_numeric($request->primary_image), function ($q) use ($request) {
                    $q->where('id', (int)$request->primary_image);
                })
                ->first();
            if ($primary) {
                $primary->is_primary = true;
                $primary->save();
            }
        }

        ActivityLogger::log('car.updated', $car, [
            'before' => array_intersect_key($before, array_flip(['car_model_id','trim','year','mileage','fuel_type','transmission','color','price','condition','status'])),
            'after' => $car->only(['car_model_id','trim','year','mileage','fuel_type','transmission','color','price','condition','status'])
        ]);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car updated successfully.');
    }

    public function destroy(Car $car)
    {
        // Delete images first (files + records)
        foreach ($car->images as $img) {
            Storage::disk('public')->delete($img->path);
        }
    $snapshot = $car->toArray();
    $car->delete();
    ActivityLogger::log('car.deleted', null, ['attributes' => $snapshot], $snapshot['id'] ?? null);

        return redirect()->route('admin.cars.index')
            ->with('success', 'Car deleted successfully.');
    }

    public function reorderImages(Request $request, Car $car)
    {
        // Expecting an ordered array of image IDs belonging to this car
        $data = $request->validate([
            'order' => 'required|array',
            'order.*' => 'integer|exists:car_images,id'
        ]);

        $imageIds = $data['order'];
        // Ensure all IDs belong to this car; reject if mismatch to avoid tampering
        $count = CarImage::where('car_id', $car->id)->whereIn('id', $imageIds)->count();
        if ($count !== count($imageIds)) {
            return response()->json(['message' => 'Invalid image set'], 422);
        }

        // Update sort_order in a single transaction
    DB::transaction(function () use ($imageIds, $car) {
            foreach ($imageIds as $index => $id) {
                CarImage::where('car_id', $car->id)->where('id', $id)
                    ->update(['sort_order' => $index]);
            }
        });

    ActivityLogger::log('car.images.reordered', $car, ['order' => $imageIds]);
    return response()->json(['message' => 'Order updated']);
    }

    public function regenerateImages(Request $request, Car $car)
    {
        // Optionally allow force flag to bypass recent optimization guard
        $force = $request->boolean('force');
        $count = 0;
        foreach ($car->images as $img) {
            if (!$img->original_path) {
                // Backfill original_path if missing (legacy) so future runs consistent
                $img->original_path = $img->path;
            }
            // Reset markers so OptimizeCarImage job will re-run optimization
            if ($force || true) { // currently always queue; could add freshness condition
                $img->reoptimized_at = null;
                $img->save();
                OptimizeCarImage::dispatch($img->id);
                $count++;
            }
        }
        ActivityLogger::log('car.images.regenerated', $car, ['count' => $count]);
        return back()->with('success', "Queued regeneration for {$count} image(s).");
    }
}
