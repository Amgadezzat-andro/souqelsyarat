<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Brand;
use App\Models\Offer;
use App\Models\Lead;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $total_cars = Car::count();
        $available_cars = Car::where('status', 'available')->count();
        $sold_cars = Car::where('status', 'sold')->count();
        $total_brands = Brand::count();
        $active_offers = Offer::where('validity', '>=', now())->count();
        $total_leads = Lead::count();
        $new_leads = Lead::where('status', 'new')->count();
        $contacted_leads = Lead::where('status', 'contacted')->count();

        $recent_leads = Lead::latest()->take(5)->get();
        $recent_cars = Car::with('carModel.brand')->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'total_cars',
            'available_cars',
            'sold_cars',
            'total_brands',
            'active_offers',
            'total_leads',
            'new_leads',
            'contacted_leads',
            'recent_leads',
            'recent_cars'
        ));
    }
}
