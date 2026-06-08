<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use Illuminate\Http\Request;

class OfferController extends Controller
{
    public function index()
    {
        $offers = Offer::visible()
            ->orderBy('sort_order')
            ->latest()
            ->paginate(12);
        return view('offers.index', compact('offers'));
    }
}
