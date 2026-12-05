@extends('layouts.app')

@section('title', config('app.name') . ' — Book beauty appointments online')

@section('content')
    <section class="hero">
        <div class="container">
            <p class="eyebrow">Beauty &amp; grooming, booked simply</p>
            <h1>Find a salon you love. Book in a minute.</h1>
            <p class="lead">Browse local salons, compare services and prices, and reserve a time that suits you.</p>

            <form action="{{ route('salons.index') }}" method="GET" class="searchbar" role="search">
                <input type="search" name="search" placeholder="Search by salon name or area" aria-label="Search salons">
                <button type="submit" class="btn btn--primary">Search</button>
            </form>

            @if ($popular->isNotEmpty())
                <div class="chips-inline">
                    <span>Popular:</span>
                    @foreach ($popular as $service)
                        <a href="{{ route('salons.index', ['service_type' => $service]) }}">{{ $service }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="steps">
                <div class="step">
                    <h3>Discover</h3>
                    <p>Search by name or area and filter by the service you want.</p>
                </div>
                <div class="step">
                    <h3>Choose a time</h3>
                    <p>See real availability and pick a slot that fits your day.</p>
                </div>
                <div class="step">
                    <h3>Show up</h3>
                    <p>Get confirmation from the salon. Pay a small deposit to save 5%.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="section section--alt">
        <div class="container">
            <div class="row row--between" style="margin-bottom:1.5rem">
                <h2 class="mb-0">Featured salons</h2>
                <a href="{{ route('salons.index') }}" class="btn btn--ghost btn--sm">View all</a>
            </div>

            @if ($featured->isEmpty())
                <div class="empty">
                    <h3>No salons yet</h3>
                    <p>Be the first to list your salon.</p>
                </div>
            @else
                <div class="grid grid--3">
                    @foreach ($featured as $salon)
                        <x-salon-card :salon="$salon" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @guest
        <section class="section">
            <div class="container">
                <div class="cta">
                    <div>
                        <h2>Run a salon?</h2>
                        <p>List your services, set your availability and let customers book online.</p>
                    </div>
                    <a href="{{ route('register') }}" class="btn">List your salon</a>
                </div>
            </div>
        </section>
    @endguest
@endsection
