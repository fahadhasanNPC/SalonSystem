<?php

namespace App\Http\Controllers;

use App\Models\Salon;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Salon::with('images')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withMin('services', 'price')
            ->inRandomOrder()
            ->limit(6)
            ->get();

        $popular = Service::query()
            ->select('name')
            ->distinct()
            ->orderBy('name')
            ->limit(6)
            ->pluck('name');

        return view('home', compact('featured', 'popular'));
    }
}
