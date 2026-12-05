<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Deposit flow using a DUMMY test-mode checkout ("Demo Pay").
 *
 * Nothing is charged and no card or wallet details are read: the page's input
 * fields are display-only and never submitted. The only data posted is the
 * chosen payment method and the simulated outcome (success / failed).
 *
 * To go live, replace `process()` with a call to a real gateway (SSLCommerz,
 * Stripe, ...) and mark the appointment paid only after the gateway's
 * server-side verification succeeds.
 */
class PaymentController extends Controller
{
    public function show(Request $request, Appointment $appointment)
    {
        $this->authorizePayment($request, $appointment);

        return view('payment.show', [
            'appointment' => $appointment->load(['salon', 'service']),
            'deposit' => Appointment::depositFor($appointment->price),
            'discounted' => Appointment::discountedFor($appointment->price),
            'methods' => config('salon.payment_methods'),
        ]);
    }

    public function process(Request $request, Appointment $appointment)
    {
        $this->authorizePayment($request, $appointment);

        $data = $request->validate([
            'payment_method' => ['required', Rule::in(array_keys(config('salon.payment_methods')))],
            'outcome' => ['required', Rule::in(['success', 'failed'])],
        ]);

        // Simulated decline: nothing is saved, the customer can try again.
        if ($data['outcome'] === 'failed') {
            return redirect()->route('payment.show', $appointment)
                ->with('error', 'Payment failed (simulated). No money was taken. Please try again.');
        }

        $appointment->update([
            'has_paid_deposit' => true,
            'deposit_amount' => Appointment::depositFor($appointment->price),
            'discounted_price' => Appointment::discountedFor($appointment->price),
            'payment_method' => $data['payment_method'],
            'payment_status' => 'completed',
            'transaction_id' => 'DEMO-' . strtoupper(Str::random(10)),
        ]);

        UserNotification::send(
            $appointment->salon->owner_id,
            "Deposit received from {$request->user()->name}.",
            'payment',
            $appointment->id
        );

        return redirect()->route('customer.dashboard')
            ->with('success', 'Deposit received! Your 5% discount has been applied.');
    }

    private function authorizePayment(Request $request, Appointment $appointment): void
    {
        abort_unless($appointment->customer_id === $request->user()->id, 403);

        if (! $appointment->canPayDeposit()) {
            abort(403, 'This appointment cannot take a deposit.');
        }
    }
}
