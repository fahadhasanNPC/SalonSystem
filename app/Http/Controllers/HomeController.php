<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Review;
use App\Models\Salon;
use App\Models\Service;
use App\Models\TimeSlot;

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

        // Spotlight: one real salon with its first services and next open times.
        $spotlight = $featured->first();
        $others = $featured->skip(1)->first();

        if ($spotlight) {
            $spotlight->load(['services' => fn ($q) => $q->orderBy('price')->limit(3)]);
            $spotlight->setRelation('nextSlots', TimeSlot::where('salon_id', $spotlight->id)
                ->available()->upcoming()
                ->orderBy('date')->orderBy('start_time')
                ->limit(4)->get());
        }

        $serviceNames = Service::query()->select('name')->distinct()->orderBy('name')->limit(14)->pluck('name');

        $stats = [
            'salons' => Salon::count(),
            'services' => Service::count(),
            'booked' => Appointment::where('status', 'completed')->count(),
        ];

        $reviews = Review::with(['customer', 'salon'])
            ->whereNotNull('comment')->where('comment', '!=', '')
            ->latest()->limit(3)->get();

        return view('home', compact('featured', 'spotlight', 'others', 'serviceNames', 'stats', 'reviews'));
    }
}
