<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Salon;
use App\Models\TimeSlot;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function create(Request $request, Salon $salon)
    {
        $services = $salon->services()->orderBy('name')->get();

        if ($services->isEmpty()) {
            return redirect()->route('salons.show', $salon)
                ->with('error', 'This salon has not listed any services yet.');
        }

        $slotsByDate = $salon->timeSlots()
            ->available()
            ->upcoming()
            ->orderBy('date')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn (TimeSlot $slot) => $slot->date->toDateString());

        return view('booking.create', [
            'salon' => $salon,
            'services' => $services,
            'slotsByDate' => $slotsByDate,
            'selectedService' => (int) $request->query('service', $services->first()->id),
        ]);
    }

    public function store(Request $request, Salon $salon)
    {
        $data = $request->validate([
            'service_id' => ['required', 'integer'],
            'time_slot_id' => ['required', 'integer'],
        ], [
            'service_id.required' => 'Please choose a service.',
            'time_slot_id.required' => 'Please pick a date and time.',
        ]);

        $payDeposit = $request->boolean('pay_deposit');
        $user = $request->user();

        $appointment = DB::transaction(function () use ($salon, $data, $payDeposit, $user) {
            $service = $salon->services()->find($data['service_id']);

            if (! $service) {
                throw ValidationException::withMessages(['service_id' => 'That service is not offered by this salon.']);
            }

            // Lock the slot row so two customers can't grab it at the same moment.
            $slot = TimeSlot::query()
                ->where('salon_id', $salon->id)
                ->whereKey($data['time_slot_id'])
                ->available()
                ->upcoming()
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                throw ValidationException::withMessages([
                    'time_slot_id' => 'Sorry, that time is no longer available. Please pick another.',
                ]);
            }

            $slot->update(['is_available' => false]);

            return Appointment::create([
                'customer_id' => $user->id,
                'salon_id' => $salon->id,
                'service_id' => $service->id,
                'time_slot_id' => $slot->id,
                'date' => $slot->date->toDateString(),
                'time' => $slot->start_time,
                'status' => Appointment::PENDING,
                'price' => $service->price,
                'deposit_amount' => $payDeposit ? Appointment::depositFor($service->price) : 0,
                'discounted_price' => $payDeposit ? Appointment::discountedFor($service->price) : 0,
                'payment_status' => $payDeposit ? 'pending' : 'unpaid',
            ]);
        });

        UserNotification::send(
            $salon->owner_id,
            "New booking request from {$user->name} for {$appointment->service->name}.",
            'appointment',
            $appointment->id
        );

        if ($payDeposit) {
            return redirect()->route('payment.show', $appointment);
        }

        return redirect()->route('customer.dashboard')
            ->with('success', 'Appointment requested! The salon will confirm it shortly.');
    }

    /** "Book again" shortcut from the customer's history. */
    public function again(Request $request, Appointment $appointment)
    {
        abort_unless($appointment->customer_id === $request->user()->id, 403);

        return redirect()->route('booking.create', [
            'salon' => $appointment->salon_id,
            'service' => $appointment->service_id,
        ]);
    }
}
