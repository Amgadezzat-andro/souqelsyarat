<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use Illuminate\Http\Request;
use App\Support\ActivityLogger;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OfferController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:offers.view', only: ['index', 'show']),
            new Middleware('permission:offers.manage', only: ['create', 'store', 'edit', 'update', 'destroy']),
        ];
    }

    public function index()
    {
        $offers = Offer::latest()->paginate(20);
        return view('admin.offers.index', compact('offers'));
    }

    public function create()
    {
        return view('admin.offers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_ar' => 'nullable|string',
            'validity' => 'nullable|date|after:today',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

    $offer = Offer::create($validated);
    ActivityLogger::log('offer.created', $offer, ['attributes' => $offer->toArray()]);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offer created successfully.');
    }

    public function show(Offer $offer)
    {
        return view('admin.offers.show', compact('offer'));
    }

    public function edit(Offer $offer)
    {
        return view('admin.offers.edit', compact('offer'));
    }

    public function update(Request $request, Offer $offer)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'description' => 'required|string',
            'description_ar' => 'nullable|string',
            'validity' => 'nullable|date',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

    $tracked = ['title','title_ar','description','description_ar','validity','is_active','sort_order'];
    $before = $offer->only($tracked);
    $offer->update($validated);
    ActivityLogger::log('offer.updated', $offer, ['before' => $before, 'after' => $offer->only($tracked)]);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offer updated successfully.');
    }

    public function destroy(Offer $offer)
    {
    $snapshot = $offer->toArray();
    $offer->delete();
    ActivityLogger::log('offer.deleted', null, ['attributes' => $snapshot], $snapshot['title'] ?? null);

        return redirect()->route('admin.offers.index')
            ->with('success', 'Offer deleted successfully.');
    }
}
