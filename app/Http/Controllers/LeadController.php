<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Brand;
use App\Models\CarModel;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function showBuyForm()
    {
        $brands = Brand::with('carModels:id,brand_id,name')->orderBy('name')->get(['id','name']);
        $years = collect(range(now()->year, now()->year - 20))->values();
        // Precompute lightweight structure for front-end (avoid complex mapping inside Blade @json)
        $brandData = $brands->map(function($b){
            return [
                'id' => $b->id,
                'name' => $b->name,
                'models' => $b->carModels->map(function($m){
                    return [ 'id' => $m->id, 'name' => $m->name ];
                })->values(),
            ];
        })->values();

        return view('leads.buy', compact('brands','years','brandData'));
    }

    public function storeBuyForm(Request $request)
    {
        $validated = $request->validate([
            'brand_id' => 'required|exists:brands,id',
            'car_model_id' => 'required|exists:car_models,id',
            'year' => 'nullable|integer|min:1990|max:'.(now()->year+1),
            'condition' => 'nullable|string|max:50',
            'budget' => 'nullable|numeric|min:0',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string|max:2000',
            'terms_accepted' => 'required|accepted',
        ]);

        $brand = Brand::find($validated['brand_id']);
        $model = CarModel::find($validated['car_model_id']);

        Lead::create([
            'lead_type' => 'buy',
            'status' => 'new',
            'type' => 'buy',
            'brand' => $brand?->name,
            'model' => $model?->name,
            'year' => $validated['year'] ?? null,
            'condition' => $validated['condition'] ?? null,
            'budget' => $validated['budget'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()->route('home')->with('success', 'Your request has been submitted successfully!');
    }

    public function showSellForm()
    {
        return view('leads.sell');
    }

    public function storeSellForm(Request $request)
    {
        $validated = $request->validate([
            'car_type_model' => 'required|string|max:255',
            'edition_trim' => 'nullable|string|max:255',
            'mileage' => 'nullable|integer|min:0',
            'asking_price' => 'nullable|numeric|min:0',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'photos' => 'nullable|array',
            'photos.*' => 'image|max:2048',
            'terms_accepted' => 'required|accepted',
        ]);

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $photoPaths[] = $photo->store('leads/photos', 'public');
            }
        }

        Lead::create([
            'lead_type' => 'sell',
            'status' => 'new',
            'car_type_model' => $validated['car_type_model'],
            'edition_trim' => $validated['edition_trim'] ?? null,
            'mileage' => $validated['mileage'] ?? null,
            'asking_price' => $validated['asking_price'] ?? null,
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'photos' => !empty($photoPaths) ? json_encode($photoPaths) : null,
        ]);

        return redirect()->route('home')->with('success', 'Your request has been submitted successfully!');
    }
}
