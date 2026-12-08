<div class="appt">
    <div class="appt__date">
        <small>{{ $appointment->date->format('M') }}</small>
        <b>{{ $appointment->date->format('j') }}</b>
    </div>

    <div>
        <p class="appt__title">{{ $appointment->customer->name }}, {{ $appointment->service->name }}</p>
        <p class="meta-row">
            <span>{{ $appointment->date->format('D') }} {{ $appointment->time_label }}</span>
            <span><x-money :amount="$appointment->final_price" /></span>
        </p>
        <div class="mt-1">
            <x-status-badge :status="$appointment->status" />
            @if ($appointment->has_paid_deposit)<span class="badge badge--paid">Deposit paid</span>@endif
        </div>
    </div>

    <div class="appt__actions">
        <a href="{{ route('appointments.show', $appointment) }}" class="btn btn--ghost btn--sm">Details</a>

        @if ($appointment->status === 'pending')
            <form method="POST" action="{{ route('owner.appointments.confirm', $appointment) }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn--primary btn--sm">Confirm</button>
            </form>
        @endif

        @if ($appointment->status === 'confirmed')
            <form method="POST" action="{{ route('owner.appointments.complete', $appointment) }}" class="inline-form">
                @csrf
                <button type="submit" class="btn btn--primary btn--sm">Complete</button>
            </form>
        @endif

        @if ($appointment->isCancellable())
            <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="inline-form"
                  onsubmit="return confirm('Cancel this appointment? The customer will be notified.')">
                @csrf
                <button type="submit" class="btn btn--danger btn--sm">Cancel</button>
            </form>
        @endif
    </div>
</div>
