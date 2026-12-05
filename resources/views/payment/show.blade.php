@extends('layouts.app')

@section('title', 'Pay deposit — ' . config('app.name'))

@section('content')
    <div class="container container--narrow">
        <div class="page-head">
            <div>
                <p class="eyebrow">Secure your booking</p>
                <h1>Pay your deposit</h1>
            </div>
        </div>

        <div class="gateway">
            <div class="gateway__bar">
                <strong>Demo Pay</strong>
                <span class="gateway__test">TEST MODE</span>
            </div>

            <div class="gateway__body">
                <div class="gateway__merchant">
                    <div>
                        <strong>{{ $appointment->salon->name }}</strong>
                        <p class="meta">{{ $appointment->service->name }} · {{ $appointment->date->format('D, M j') }} · {{ $appointment->time_label }}</p>
                    </div>
                    <div class="right">
                        <span class="muted small">Amount due</span>
                        <div class="gateway__amount"><x-money :amount="$deposit" /></div>
                    </div>
                </div>

                <p class="hint" style="margin:0 0 1.25rem">
                    Paying the deposit brings the service down to <strong><x-money :amount="$discounted" /></strong> (5% off).
                </p>

                <form method="POST" action="{{ route('payment.process', $appointment) }}" data-gateway>
                    @csrf

                    <span class="label">Pay with</span>
                    <div class="row" style="margin-bottom:1rem">
                        @foreach ($methods as $key => $label)
                            <label class="slot">
                                <input type="radio" name="payment_method" value="{{ $key }}" data-method="{{ $key }}"
                                       @checked(old('payment_method', array_key_first($methods)) === $key)>
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>

                    {{-- Display-only demo fields: no "name" attribute, so nothing here is ever submitted. --}}
                    <div data-panel="card">
                        <div class="field">
                            <label>Card number</label>
                            <input type="text" value="4111 1111 1111 1111" readonly tabindex="-1">
                        </div>
                        <div class="field-row">
                            <div class="field"><label>Expiry</label><input type="text" value="12 / 30" readonly tabindex="-1"></div>
                            <div class="field"><label>CVV</label><input type="text" value="123" readonly tabindex="-1"></div>
                        </div>
                    </div>

                    <div data-panel="wallet" hidden>
                        <div class="field">
                            <label>Wallet number</label>
                            <input type="text" value="01XXXXXXXXX" readonly tabindex="-1">
                        </div>
                        <div class="field">
                            <label>PIN</label>
                            <input type="text" value="••••" readonly tabindex="-1">
                        </div>
                    </div>

                    <p class="gateway__note">
                        This is a demo checkout. The values above are placeholders, nothing is charged,
                        and no real card or wallet details are ever collected. Never enter real payment details here.
                    </p>

                    <button type="submit" name="outcome" value="success" class="btn btn--primary btn--block">
                        Pay <x-money :amount="$deposit" />
                    </button>

                    <div class="row mt-2" style="justify-content:space-between">
                        <button type="submit" name="outcome" value="failed" class="btn btn--ghost btn--sm">Simulate failed payment</button>
                        <a href="{{ route('customer.dashboard') }}" class="btn btn--ghost btn--sm">Cancel, pay later</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var form = document.querySelector('[data-gateway]');
            if (!form) return;

            var panels = form.querySelectorAll('[data-panel]');

            function sync() {
                var checked = form.querySelector('[name=payment_method]:checked');
                var key = checked ? checked.value : '';
                var panel = key === 'card' ? 'card' : 'wallet';
                panels.forEach(function (p) { p.hidden = p.dataset.panel !== panel; });
            }

            form.addEventListener('change', sync);
            sync();
        })();
    </script>
@endpush
