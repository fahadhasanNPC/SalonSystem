@extends('layouts.app')

@section('title', 'My bookings — ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Hello, {{ Str::before(auth()->user()->name, ' ') }}</h1>
                <p>Your appointments in one place.</p>
            </div>
            <div class="row">
                <a href="{{ route('customer.profile') }}" class="btn btn--ghost btn--sm">Edit profile</a>
                <a href="{{ route('salons.index') }}" class="btn btn--primary btn--sm">Book a service</a>
            </div>
        </div>

        <div class="split">
            <div>
                <section class="card">
                    <div class="card__head"><h2>Upcoming</h2></div>

                    @forelse ($upcoming as $appointment)
                        @include('customer._appointment-row', ['appointment' => $appointment, 'mode' => 'upcoming'])
                    @empty
                        <div class="empty">
                            <h3>Nothing booked yet</h3>
                            <p>Find a salon and reserve your next appointment.</p>
                            <a href="{{ route('salons.index') }}" class="btn btn--primary btn--sm">Find salons</a>
                        </div>
                    @endforelse
                </section>

                @if ($history->isNotEmpty())
                    <section class="card mt-3">
                        <div class="card__head"><h2>History</h2></div>
                        @foreach ($history as $appointment)
                            @include('customer._appointment-row', ['appointment' => $appointment, 'mode' => 'history'])
                        @endforeach
                        {{ $history->links('pagination') }}
                    </section>
                @endif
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
