<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Salon;
use App\Models\Service;
use Illuminate\Http\Request;

class SalonController extends Controller
{
    /** Browse / search salons. */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $serviceType = trim((string) $request->query('service_type', ''));
        $sort = $request->query('sort', 'rating');

        $salons = Salon::query()
            ->with('images')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withMin('services', 'price')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($serviceType !== '', function ($query) use ($serviceType) {
                $query->whereHas('services', fn ($s) => $s->where('name', 'like', "%{$serviceType}%"));
            })
            ->when($sort === 'price', fn ($q) => $q->orderBy('services_min_price'))
            ->when($sort === 'name', fn ($q) => $q->orderBy('name'))
            ->when($sort === 'rating', fn ($q) => $q->orderByDesc('reviews_avg_rating')->orderBy('name'))
            ->paginate(9)
            ->withQueryString();

        $serviceTypes = Service::query()->select('name')->distinct()->orderBy('name')->pluck('name');

        return view('salons.index', compact('salons', 'serviceTypes', 'search', 'serviceType', 'sort'));
    }

    /** Public salon page. */
    public function show(Request $request, Salon $salon)
    {
        $salon->load([
            'images',
            'services' => fn ($q) => $q->orderBy('name'),
            'employees',
            'reviews' => fn ($q) => $q->with('customer')->latest(),
        ]);

        $user = $request->user();

        $canReview = $user
            && $user->isCustomer()
            && Appointment::where('customer_id', $user->id)
                ->where('salon_id', $salon->id)
                ->where('status', Appointment::COMPLETED)
                ->exists();

        $myReview = $user ? $salon->reviews->firstWhere('customer_id', $user->id) : null;

        return view('salons.show', [
            'salon' => $salon,
            'avgRating' => $salon->reviews->avg('rating') ?: 0,
            'canReview' => $canReview,
            'myReview' => $myReview,
        ]);
    }
}
