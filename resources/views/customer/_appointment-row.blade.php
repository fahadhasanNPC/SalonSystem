<div class="appt">
    <div class="appt__date">
        <small>{{ $appointment->date->format('M') }}</small>
        <b>{{ $appointment->date->format('j') }}</b>
    </div>

    <div>
        <p class="appt__title">{{ $appointment->service->name }}</p>
        <p class="meta-row">
            <a href="{{ route('salons.show', $appointment->salon_id) }}">{{ $appointment->salon->name }}</a>
            <span>{{ $appointment->time_label }}</span>
            <span><x-money :amount="$appointment->final_price" /></span>
        </p>
        <div class="mt-1">
            <x-status-badge :status="$appointment->status" />
            @if ($appointment->has_paid_deposit)<span class="badge badge--paid">Deposit paid</span>@endif
        </div>
    </div>

    <div class="appt__actions">
        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn--ghost btn--sm">Details</a>

        @if ($appointment->canPayDeposit())
            <a href="{{ route('payment.show', $appointment) }}" class="btn btn--primary btn--sm">Pay deposit</a>
        @endif

        @if ($appointment->isCancellable())
            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="inline-form"
                  onsubmit="return confirm('Cancel this appointment?')">
                @csrf
                <button type="submit" class="btn btn--danger btn--sm">Cancel</button>
            </form>
        @endif

        @if ($mode === 'history')
            <form method="POST" action="{{ route('booking.again', $appointment) }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn--ghost btn--sm">Book again</button>
            </form>
            @if ($appointment->status === 'completed')
                <a href="{{ route('salons.show', $appointment->salon_id) }}#reviews" class="btn btn--ghost btn--sm">Review</a>
            @endif
        @endif
    </div>
</div>
