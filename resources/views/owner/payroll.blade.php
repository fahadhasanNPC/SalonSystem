@extends('layouts.app')

@section('title', 'Payroll | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>Payroll</h1>
                <p>Calculate and record monthly salaries. Payments are logged here; no real money moves.</p>
            </div>
            <div class="row">
                <a href="{{ route('owner.payroll.index', ['month' => $prev]) }}" class="btn btn--sm btn--ghost" aria-label="Previous month"><i class="ph-light ph-caret-left" aria-hidden="true"></i></a>
                <strong>{{ $periodLabel }}</strong>
                <a href="{{ route('owner.payroll.index', ['month' => $next]) }}" class="btn btn--sm btn--ghost" aria-label="Next month"><i class="ph-light ph-caret-right" aria-hidden="true"></i></a>
            </div>
        </div>

        <div class="stats stats--3">
            <div class="stat"><div class="stat__label">Still to pay</div><div class="stat__value"><x-money :amount="$totals['due']" :decimals="0" /></div></div>
            <div class="stat"><div class="stat__label">Paid this month</div><div class="stat__value"><x-money :amount="$totals['paid']" :decimals="0" /></div></div>
            <div class="stat"><div class="stat__label">Team on payroll</div><div class="stat__value">{{ $payments->count() }}</div></div>
        </div>

        <section class="card card--flush mt-3">
            <div class="card__head" style="padding:1.4rem 1.6rem 0">
                <h2>{{ $periodLabel }}</h2>
                <div class="row">
                    @if ($missing->isNotEmpty())
                        <form method="POST" action="{{ route('owner.payroll.generate') }}" class="inline-form">
                            @csrf
                            <input type="hidden" name="month" value="{{ $period }}">
                            <button type="submit" class="btn btn--primary btn--sm">Create {{ $missing->count() }} salary {{ \Illuminate\Support\Str::plural('line', $missing->count()) }}</button>
                        </form>
                    @endif
                    @if ($payments->where('status', 'pending')->isNotEmpty())
                        <form method="POST" action="{{ route('owner.payroll.pay-all') }}" class="inline-form row">
                            @csrf
                            <input type="hidden" name="month" value="{{ $period }}">
                            <select name="method" aria-label="Payment method" style="width:auto">
                                @foreach ($methods as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach
                            </select>
                            <button type="submit" class="btn btn--sm" onclick="return confirm('Mark every pending salary this month as paid?')">Pay all</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($payments->isEmpty())
                <div class="empty">
                    <i class="ph-light ph-wallet" aria-hidden="true"></i>
                    <h3>No salary lines for {{ $periodLabel }}</h3>
                    <p>Set a monthly salary for your team below, then create this month's lines.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Employee</th><th>Base</th><th>Bonus</th><th>Deduction</th><th>Net pay</th><th>Status</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($payments as $p)
                                <tr>
                                    <td><strong>{{ $p->employee->name }}</strong><div class="muted small">{{ $p->employee->role }}</div></td>
                                    <td class="nowrap"><x-money :amount="$p->base_amount" /></td>
                                    <td class="nowrap"><x-money :amount="$p->bonus" /></td>
                                    <td class="nowrap"><x-money :amount="$p->deduction" /></td>
                                    <td class="nowrap"><strong><x-money :amount="$p->net_amount" /></strong></td>
                                    <td>
                                        @if ($p->is_paid)
                                            <span class="badge badge--paid">paid</span>
                                            <div class="muted small">{{ $methods[$p->method] ?? $p->method }}, {{ $p->paid_on?->format('M j') }}<br>{{ $p->reference }}</div>
                                        @else
                                            <span class="badge badge--pending">pending</span>
                                        @endif
                                    </td>
                                    <td class="right">
                                        @unless ($p->is_paid)
                                            <details class="edit">
                                                <summary>Adjust</summary>
                                                <form method="POST" action="{{ route('owner.payroll.update', $p) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="field-row">
                                                        <div class="field"><label for="b-{{ $p->id }}">Bonus</label><input type="number" id="b-{{ $p->id }}" name="bonus" min="0" step="0.01" value="{{ $p->bonus }}"></div>
                                                        <div class="field"><label for="d-{{ $p->id }}">Deduction</label><input type="number" id="d-{{ $p->id }}" name="deduction" min="0" step="0.01" value="{{ $p->deduction }}"></div>
                                                    </div>
                                                    <div class="field"><label for="n-{{ $p->id }}">Note</label><input type="text" id="n-{{ $p->id }}" name="note" value="{{ $p->note }}" maxlength="200"></div>
                                                    <button type="submit" class="btn btn--primary btn--sm">Save</button>
                                                </form>
                                            </details>
                                            <details class="edit">
                                                <summary>Pay</summary>
                                                <form method="POST" action="{{ route('owner.payroll.pay', $p) }}">
                                                    @csrf
                                                    <div class="field"><label for="m-{{ $p->id }}">Method</label>
                                                        <select id="m-{{ $p->id }}" name="method">@foreach ($methods as $key => $label)<option value="{{ $key }}">{{ $label }}</option>@endforeach</select>
                                                    </div>
                                                    <div class="field"><label for="r-{{ $p->id }}">Reference (optional)</label><input type="text" id="r-{{ $p->id }}" name="reference" maxlength="60"></div>
                                                    <button type="submit" class="btn btn--primary btn--sm">Pay <x-money :amount="$p->net_amount" /></button>
                                                </form>
                                            </details>
                                        @endunless
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="grid grid--2 mt-3">
            <section class="card">
                <h3>Pay details</h3>
                @forelse ($employees as $e)
                    <form method="POST" action="{{ route('owner.payroll.salary', $e) }}" class="pay-row">
                        @csrf
                        @method('PUT')
                        <strong>{{ $e->name }}</strong>
                        <input type="number" name="monthly_salary" value="{{ $e->monthly_salary }}" min="0" step="0.01" placeholder="Salary" aria-label="Monthly salary for {{ $e->name }}">
                        <input type="date" name="joined_on" value="{{ $e->joined_on?->format('Y-m-d') }}" aria-label="Start date for {{ $e->name }}">
                        <label class="check"><input type="checkbox" name="is_active" value="1" @checked($e->is_active)> Active</label>
                        <button type="submit" class="btn btn--sm">Save</button>
                    </form>
                @empty
                    <p class="muted">Add team members first on the <a href="{{ route('owner.employees.index') }}" class="link">Team</a> page, or hire from an application.</p>
                @endforelse
            </section>

            <section class="card">
                <h3>Recent months</h3>
                @forelse ($history as $h)
                    <div class="note-item">
                        <span>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m-d', $h->period . '-01')->format('F Y') }}<small>{{ $h->n }} {{ \Illuminate\Support\Str::plural('payment', $h->n) }}</small></span>
                        <strong><x-money :amount="$h->total" /></strong>
                    </div>
                @empty
                    <p class="muted">Paid months will be listed here.</p>
                @endforelse
            </section>
        </div>
    </div>
@endsection
