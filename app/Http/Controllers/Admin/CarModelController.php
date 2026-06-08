<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CarModel;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Support\ActivityLogger;

class CarModelController extends Controller
{
    public function index()
    {
        $carModels = CarModel::with('brand')->withCount('cars')->paginate(20);
        return view('admin.car-models.index', compact('carModels'));
    }

    public function create()
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.car-models.create', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
        ]);

    $model = CarModel::create($validated);
    ActivityLogger::log('car_model.created', $model, ['attributes' => $model->toArray()]);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Car model created successfully.');
    }

    public function show(CarModel $carModel)
    {
        $carModel->load(['brand', 'cars']);
        return view('admin.car-models.show', compact('carModel'));
    }

    public function edit(CarModel $carModel)
    {
        $brands = Brand::orderBy('name')->get();
        return view('admin.car-models.edit', compact('carModel', 'brands'));
    }

    public function update(Request $request, CarModel $carModel)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'name' => 'required|string|max:255',
        ]);

    $before = $carModel->only(['brand_id','name']);
    $carModel->update($validated);
    ActivityLogger::log('car_model.updated', $carModel, ['before' => $before, 'after' => $carModel->only(['brand_id','name'])]);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Car model updated successfully.');
    }

    public function destroy(CarModel $carModel)
    {
    $snapshot = $carModel->toArray();
    $carModel->delete();
    ActivityLogger::log('car_model.deleted', null, ['attributes' => $snapshot], $snapshot['name'] ?? null);

        return redirect()->route('admin.car-models.index')
            ->with('success', 'Car model deleted successfully.');
    }
}
