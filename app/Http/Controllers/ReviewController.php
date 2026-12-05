<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Review;
use App\Models\Salon;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Salon $salon)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = $request->user();

        $hasCompleted = Appointment::where('customer_id', $user->id)
            ->where('salon_id', $salon->id)
            ->where('status', Appointment::COMPLETED)
            ->exists();

        if (! $hasCompleted) {
            return back()->with('error', 'You can only review a salon after a completed appointment.');
        }

        $review = Review::updateOrCreate(
            ['customer_id' => $user->id, 'salon_id' => $salon->id],
            $data
        );

        return redirect()->route('salons.show', $salon)
            ->with('success', $review->wasRecentlyCreated ? 'Thanks for your review!' : 'Your review has been updated.');
    }
}
