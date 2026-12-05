<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\TimeSlot;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    /** Appointment detail + message thread. Visible to the customer and the salon owner only. */
    public function show(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        $this->authorizeParty($appointment, $user->id);

        $appointment->load(['salon.owner', 'customer', 'service']);

        // Opening the thread marks incoming messages as read.
        $appointment->messages()
            ->where('receiver_id', $user->id)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('appointments.show', [
            'appointment' => $appointment,
            'messages' => $appointment->messages()->with('sender')->oldest()->get(),
        ]);
    }

    /** Owner: pending -> confirmed */
    public function confirm(Request $request, Appointment $appointment)
    {
        $this->authorizeOwner($appointment, $request->user()->id);

        if ($appointment->status !== Appointment::PENDING) {
            return back()->with('error', 'Only pending appointments can be confirmed.');
        }

        $appointment->update(['status' => Appointment::CONFIRMED]);

        UserNotification::send(
            $appointment->customer_id,
            "Your appointment at {$appointment->salon->name} has been confirmed!",
            'appointment',
            $appointment->id
        );

        return back()->with('success', 'Appointment confirmed.');
    }

    /** Owner: confirmed -> completed */
    public function complete(Request $request, Appointment $appointment)
    {
        $this->authorizeOwner($appointment, $request->user()->id);

        if ($appointment->status !== Appointment::CONFIRMED) {
            return back()->with('error', 'Only confirmed appointments can be completed.');
        }

        $appointment->update(['status' => Appointment::COMPLETED]);

        UserNotification::send(
            $appointment->customer_id,
            "Your appointment at {$appointment->salon->name} is complete. We'd love your review!",
            'appointment',
            $appointment->id
        );

        return back()->with('success', 'Appointment marked as completed.');
    }

    /** Customer or owner: cancel and release the time slot. */
    public function cancel(Request $request, Appointment $appointment)
    {
        $user = $request->user();
        $this->authorizeParty($appointment, $user->id);

        if (! $appointment->isCancellable()) {
            return back()->with('error', 'This appointment can no longer be cancelled.');
        }

        DB::transaction(function () use ($appointment) {
            $appointment->update(['status' => Appointment::CANCELLED]);

            if ($appointment->time_slot_id) {
                TimeSlot::whereKey($appointment->time_slot_id)->update(['is_available' => true]);
            }
        });

        $byOwner = $appointment->salon->owner_id === $user->id;

        UserNotification::send(
            $byOwner ? $appointment->customer_id : $appointment->salon->owner_id,
            $byOwner
                ? "Your appointment at {$appointment->salon->name} was cancelled by the salon."
                : "{$user->name} cancelled their appointment.",
            'appointment',
            $appointment->id
        );

        return redirect()
            ->route($byOwner ? 'owner.dashboard' : 'customer.dashboard')
            ->with('success', 'Appointment cancelled.');
    }

    private function authorizeParty(Appointment $appointment, int $userId): void
    {
        abort_unless(
            $appointment->customer_id === $userId || $appointment->salon->owner_id === $userId,
            403
        );
    }

    private function authorizeOwner(Appointment $appointment, int $userId): void
    {
        abort_unless($appointment->salon->owner_id === $userId, 403);
    }
}
