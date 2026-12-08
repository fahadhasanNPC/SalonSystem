@extends('layouts.app')

@section('title', 'Book at ' . $salon->name . ' | ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head">
            <div>
                <h1>{{ $salon->name }}</h1>
                <p>{{ $salon->location }}</p>
            </div>
            <a href="{{ route('salons.show', $salon) }}" class="btn btn--ghost btn--sm">&larr; Back to salon</a>
        </div>

        <form method="POST" action="{{ route('booking.store', $salon) }}" class="split"
              data-booking
              data-currency="{{ config('salon.currency') }}"
              data-deposit-rate="{{ config('salon.deposit_rate') }}"
              data-discount-rate="{{ config('salon.discount_rate') }}">
            @csrf

            <div>
                {{-- 1. Service --}}
                <div class="step-title"><i class="ph-light ph-scissors" aria-hidden="true"></i><h2>Choose a service</h2></div>
                @foreach ($services as $service)
                    <label class="option">
                        <input type="radio" name="service_id" value="{{ $service->id }}"
                               data-name="{{ $service->name }}" data-price="{{ $service->price }}"
                               @checked((int) old('service_id', $selectedService) === $service->id)>
                        <span class="option__body">
                            <span>
                                <strong>{{ $service->name }}</strong>
                                <small>{{ $service->duration }} min</small>
                            </span>
                            <strong><x-money :amount="$service->price" /></strong>
                        </span>
                    </label>
                @endforeach

                {{-- 2. Date & time --}}
                <div class="step-title"><i class="ph-light ph-calendar-blank" aria-hidden="true"></i><h2>Pick a date and time</h2></div>
                @if ($slotsByDate->isEmpty())
                    <div class="card empty">
                        <h3>No times available right now</h3>
                        <p>This salon hasn't opened any upcoming slots. Please check back soon.</p>
                    </div>
                @else
                    <div class="chips" role="tablist" aria-label="Dates">
                        @foreach ($slotsByDate as $date => $slots)
                            @php($day = \Illuminate\Support\Carbon::parse($date))
                            <button type="button" class="chip {{ $loop->first ? 'is-active' : '' }}" data-date-chip="{{ $date }}">
                                {{ $day->format('D') }}
                                <small>{{ $day->format('M j') }}</small>
                            </button>
                        @endforeach
                    </div>

                    @foreach ($slotsByDate as $date => $slots)
                        @php($day = \Illuminate\Support\Carbon::parse($date))
                        <div class="slot-group {{ $loop->first ? 'is-active' : '' }}" data-slot-group="{{ $date }}">
                            @foreach ($slots as $slot)
                                <label class="slot">
                                    <input type="radio" name="time_slot_id" value="{{ $slot->id }}"
                                           data-label="{{ $day->format('D, M j') }} at {{ $slot->start_label }}"
                                           @checked((int) old('time_slot_id') === $slot->id)>
                                    <span>{{ $slot->start_label }}</span>
                                </label>
                            @endforeach
                        </div>
                    @endforeach
                @endif

                {{-- 3. Deposit --}}
                <div class="step-title"><i class="ph-light ph-wallet" aria-hidden="true"></i><h2>Deposit (optional)</h2></div>
                <label class="check card">
                    <input type="checkbox" name="pay_deposit" value="1" @checked(old('pay_deposit'))>
                    <span>
                        <strong>Pay a {{ rtrim(rtrim(number_format(config('salon.deposit_rate') * 100, 1), '0'), '.') }}% deposit and save {{ rtrim(rtrim(number_format(config('salon.discount_rate') * 100, 1), '0'), '.') }}%</strong><br>
                        <span class="muted small">You'll be taken to the payment page right after booking.</span>
                    </span>
                </label>
            </div>

            <aside class="sticky">
                <div class="card summary">
                    <h3>Summary</h3>
                    <dl>
                        <div><dt>Service</dt><dd data-sum-service>Not chosen yet</dd></div>
                        <div><dt>When</dt><dd data-sum-when>Not chosen yet</dd></div>
                        <div><dt>Price</dt><dd data-sum-price>Not chosen yet</dd></div>
                        <div data-sum-discount-row hidden><dt>Deposit discount</dt><dd>{{ rtrim(rtrim(number_format(config('salon.discount_rate') * 100, 1), '0'), '.') }}% off</dd></div>
                        <div data-sum-deposit-row hidden><dt>Deposit due now</dt><dd data-sum-deposit>Not chosen yet</dd></div>
                        <div class="total"><dt>Total</dt><dd data-sum-total>Not chosen yet</dd></div>
                    </dl>
                    <button type="submit" class="btn btn--primary btn--block mt-2" data-submit disabled>Request booking</button>
                    <p class="hint">The salon confirms your request. You can cancel from your dashboard.</p>
                </div>
            </aside>
        </form>
    </div>
@endsection
