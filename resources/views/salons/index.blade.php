@extends('layouts.app')

@section('title', 'Find salons — ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head">
            <div>
                <h1>Find a salon</h1>
                <p>{{ $salons->total() }} {{ Str::plural('salon', $salons->total()) }} found</p>
            </div>
        </div>

        <form method="GET" action="{{ route('salons.index') }}" class="filters">
            <div class="field">
                <label for="search">Name or area</label>
                <input type="search" id="search" name="search" value="{{ $search }}" placeholder="e.g. Gulshan">
            </div>
            <div class="field">
                <label for="service_type">Service</label>
                <select id="service_type" name="service_type">
                    <option value="">Any service</option>
                    @foreach ($serviceTypes as $type)
                        <option value="{{ $type }}" @selected($serviceType === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="sort">Sort by</label>
                <select id="sort" name="sort">
                    <option value="rating" @selected($sort === 'rating')>Top rated</option>
                    <option value="price" @selected($sort === 'price')>Lowest price</option>
                    <option value="name" @selected($sort === 'name')>Name</option>
                </select>
            </div>
            <button type="submit" class="btn btn--primary">Apply</button>
        </form>

        <div class="mt-3">
            @if ($salons->isEmpty())
                <div class="card empty">
                    <h3>No salons match your search</h3>
                    <p>Try a different area or service.</p>
                    <a href="{{ route('salons.index') }}" class="btn btn--ghost btn--sm">Clear filters</a>
                </div>
            @else
                <div class="grid grid--3">
                    @foreach ($salons as $salon)
                        <x-salon-card :salon="$salon" />
                    @endforeach
                </div>

                {{ $salons->links('pagination') }}
            @endif
        </div>
    </div>
@endsection
