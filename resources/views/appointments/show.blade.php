@extends('layouts.app')

@section('title', 'Appointment — ' . config('app.name'))

@section('content')
    @php($isOwner = auth()->id() === $appointment->salon->owner_id)

    <div class="container">
        <div class="page-head">
            <div>
                <p class="eyebrow">Appointment #{{ $appointment->id }}</p>
                <h1>{{ $appointment->service->name }}</h1>
                <p><x-status-badge :status="$appointment->status" /></p>
            </div>
            <a href="{{ $isOwner ? route('owner.dashboard') : route('customer.dashboard') }}" class="btn btn--ghost btn--sm">&larr; Back to dashboard</a>
        </div>

        <div class="split">
            <div>
                <section class="card" id="thread">
                    <div class="card__head"><h2>Messages</h2></div>

                    <div class="thread">
                        @forelse ($messages as $message)
                            <div class="msg {{ $message->sender_id === auth()->id() ? 'msg--mine' : '' }}">
                                {{ $message->content }}
                                <small>{{ $message->sender->name }} · {{ $message->created_at->format('M j, g:i A') }}</small>
                            </div>
                        @empty
                            <p class="muted small mb-0">No messages yet. Ask a question about this appointment below.</p>
                        @endforelse
                    </div>

                    <form method="POST" action="{{ route('messages.store', $appointment) }}">
                        @csrf
                        <div class="field">
                            <label for="content" class="label">Write a message</label>
                            <textarea id="content" name="content" maxlength="2000" required style="min-height:80px">{{ old('content') }}</textarea>
                        </div>
                        <button type="submit" class="btn btn--primary btn--sm">Send</button>
                    </form>
                </section>
            </div>

            <aside class="sticky">
                <div class="card summary">
                    <h3>Details</h3>
                    <dl>
                        <div><dt>Salon</dt><dd><a href="{{ route('salons.show', $appointment->salon_id) }}">{{ $appointment->salon->name }}</a></dd></div>
                        <div><dt>Customer</dt><dd>{{ $appointment->customer->name }}</dd></div>
                        <div><dt>Date</dt><dd>{{ $appointment->date->format('D, M j, Y') }}</dd></div>
                        <div><dt>Time</dt><dd>{{ $appointment->time_label }}</dd></div>
                        <div><dt>Duration</dt><dd>{{ $appointment->service->duration }} min</dd></div>
                        <div><dt>Price</dt><dd><x-money :amount="$appointment->price" /></dd></div>
                        @if ($appointment->has_paid_deposit)
                            <div><dt>Deposit paid</dt><dd><x-money :amount="$appointment->deposit_amount" /></dd></div>
                            <div><dt>Method</dt><dd>{{ config('salon.payment_methods.' . $appointment->payment_method, $appointment->payment_method) }}</dd></div>
                            <div><dt>Transaction</dt><dd>{{ $appointment->transaction_id }}</dd></div>
                        @endif
                        <div class="total"><dt>Total</dt><dd><x-money :amount="$appointment->final_price" /></dd></div>
                    </dl>

                    <div class="row mt-2">
                        @if ($isOwner && $appointment->status === 'pending')
                            <form method="POST" action="{{ route('owner.appointments.confirm', $appointment) }}" class="inline-form">
                                @csrf
                                <button class="btn btn--primary btn--sm">Confirm</button>
                            </form>
                        @endif
                        @if ($isOwner && $appointment->status === 'confirmed')
                            <form method="POST" action="{{ route('owner.appointments.complete', $appointment) }}" class="inline-form">
                                @csrf
                                <button class="btn btn--primary btn--sm">Mark complete</button>
                            </form>
                        @endif
                        @if (! $isOwner && $appointment->canPayDeposit())
                            <a href="{{ route('payment.show', $appointment) }}" class="btn btn--primary btn--sm">Pay deposit</a>
                        @endif
                        @if ($appointment->isCancellable())
                            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="inline-form"
                                  onsubmit="return confirm('Cancel this appointment?')">
                                @csrf
                                <button class="btn btn--danger btn--sm">Cancel</button>
                            </form>
                        @endif
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
