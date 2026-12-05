<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\TimeSlot;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TimeSlotController extends Controller
{
    public function index(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $slotsByDate = $salon->timeSlots()
            ->whereDate('date', '>=', today())
            ->whereDate('date', '<=', today()->addDays(60))
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn (TimeSlot $slot) => $slot->date->toDateString());

        return view('owner.timeslots', compact('salon', 'slotsByDate'));
    }

    public function store(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $data = $request->validate([
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'date.after_or_equal' => "You can't add slots for past dates.",
            'end_time.after' => 'End time must be after the start time.',
        ]);

        // Normalise to H:i:s so string comparison in the overlap check is reliable.
        $start = Carbon::createFromFormat('H:i', $data['start_time'])->format('H:i:s');
        $end = Carbon::createFromFormat('H:i', $data['end_time'])->format('H:i:s');

        $overlaps = $salon->timeSlots()
            ->whereDate('date', $data['date'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->exists();

        if ($overlaps) {
            return back()->withInput()->with('error', 'That time overlaps with an existing slot.');
        }

        $salon->timeSlots()->create([
            'date' => $data['date'],
            'start_time' => $start,
            'end_time' => $end,
            'is_available' => true,
        ]);

        return redirect()->route('owner.timeslots.index')->with('success', 'Time slot added.');
    }

    public function destroy(Request $request, TimeSlot $timeSlot)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($timeSlot->salon_id === $salon->id, 403);

        if (! $timeSlot->is_available) {
            return back()->with('error', 'This slot is booked. Cancel the appointment first.');
        }

        $timeSlot->delete();

        return back()->with('success', 'Time slot removed.');
    }
}
