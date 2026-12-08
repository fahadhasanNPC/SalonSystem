@extends('layouts.app')

@section('title', 'Availability | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>Availability</h1>
                <p>Open time slots customers can book (next 60 days).</p>
            </div>
        </div>

        <div class="split">
            <section class="card">
                @forelse ($slotsByDate as $date => $slots)
                    @php($day = \Illuminate\Support\Carbon::parse($date))
                    <div class="slot-day">
                        <h3>{{ $day->format('l, M j') }}@if ($day->isToday()) <span class="badge badge--confirmed">Today</span>@endif</h3>
                        <div>
                            @foreach ($slots as $slot)
                                @if ($slot->is_available)
                                    <span class="slot-tag">
                                        {{ $slot->start_label }} to {{ $slot->end_label }}
                                        <form method="POST" action="{{ route('owner.timeslots.destroy', $slot) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Remove slot">&times;</button>
                                        </form>
                                    </span>
                                @else
                                    <span class="slot-tag is-booked" title="Booked">
                                        {{ $slot->start_label }} to {{ $slot->end_label }}, booked
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @empty
                    <div class="empty">
                        <h3>No upcoming slots</h3>
                        <p>Add a time slot so customers can book you.</p>
                    </div>
                @endforelse
            </section>

            <aside class="sticky">
                <form method="POST" action="{{ route('owner.timeslots.store') }}" class="card">
                    @csrf
                    <h3>Add a slot</h3>

                    <div class="field">
                        <label for="t-date">Date</label>
                        <input type="date" id="t-date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}" required>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label for="t-start">Start</label>
                            <input type="time" id="t-start" name="start_time" value="{{ old('start_time') }}" required>
                        </div>
                        <div class="field">
                            <label for="t-end">End</label>
                            <input type="time" id="t-end" name="end_time" value="{{ old('end_time') }}" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Add slot</button>
                    <p class="hint">Each slot is one booking. Slots can't overlap.</p>
                </form>
            </aside>
        </div>
    </div>
@endsection
