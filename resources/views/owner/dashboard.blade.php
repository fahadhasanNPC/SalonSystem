@extends('layouts.app')

@section('title', 'Dashboard — ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>{{ $salon->name }}</h1>
                <p>Here's what's happening at your salon.</p>
            </div>
            <a href="{{ route('salons.show', $salon) }}" class="btn btn--ghost btn--sm">View public page</a>
        </div>

        <div class="stats">
            <div class="stat">
                <div class="stat__label">Earned this month</div>
                <div class="stat__value"><x-money :amount="$thisMonth" /></div>
            </div>
            <div class="stat">
                <div class="stat__label">Awaiting you</div>
                <div class="stat__value">{{ $pending->count() }}</div>
            </div>
            <div class="stat">
                <div class="stat__label">Today</div>
                <div class="stat__value">{{ $todayCount }}</div>
            </div>
            <div class="stat">
                <div class="stat__label">Completed</div>
                <div class="stat__value">{{ $completedCount }}</div>
            </div>
        </div>

        <div class="split mt-3">
            <div>
                <section class="card">
                    <div class="card__head"><h2>Pending requests</h2></div>
                    @forelse ($pending as $appointment)
                        @include('owner._appointment-row', ['appointment' => $appointment])
                    @empty
                        <p class="muted mb-0">No requests waiting for confirmation.</p>
                    @endforelse
                </section>

                <section class="card mt-3">
                    <div class="card__head"><h2>Confirmed</h2></div>
                    @forelse ($confirmed as $appointment)
                        @include('owner._appointment-row', ['appointment' => $appointment])
                    @empty
                        <p class="muted mb-0">No confirmed appointments.</p>
                    @endforelse
                </section>

                <section class="card mt-3">
                    <div class="card__head"><h2>Earnings history</h2></div>
                    @if ($earningsByMonth->isEmpty())
                        <p class="muted mb-0">Earnings appear here once you complete appointments.</p>
                    @else
                        <div class="table-wrap">
                            <table class="table">
                                <thead><tr><th>Month</th><th class="right">Earned</th></tr></thead>
                                <tbody>
                                    @foreach ($earningsByMonth as $month => $amount)
                                        <tr>
                                            <td>{{ \Illuminate\Support\Carbon::createFromFormat('Y-m', $month)->format('F Y') }}</td>
                                            <td class="right"><x-money :amount="$amount" /></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </section>
            </div>

            <aside class="sticky">
                <div class="card">
                    <div class="card__head">
                        <h3>New alerts</h3>
                        <a href="{{ route('notifications.index') }}" class="small">See all</a>
                    </div>
                    @forelse ($notifications as $note)
                        <div class="note-item is-unread">
                            <div>
                                <span class="dot"></span>{{ $note->content }}
                                <small>{{ $note->created_at->diffForHumans() }}</small>
                            </div>
                            <form method="POST" action="{{ route('notifications.read', $note) }}" class="inline-form">
                                @csrf
                                <button class="btn btn--ghost btn--sm">View</button>
                            </form>
                        </div>
                    @empty
                        <p class="muted small mb-0">You're all caught up.</p>
                    @endforelse
                </div>
            </aside>
        </div>
    </div>
@endsection
