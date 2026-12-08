@extends('layouts.app')

@section('title', 'Services | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>Services</h1>
                <p>What customers can book.</p>
            </div>
        </div>

        <div class="split">
            <section class="card">
                @forelse ($services as $service)
                    <div class="service-row" style="align-items:flex-start">
                        <div style="flex:1">
                            <h3>{{ $service->name }}</h3>
                            <p class="meta-row"><span>{{ $service->duration }} min</span><span><x-money :amount="$service->price" /></span>@if ($service->description)<span>{{ $service->description }}</span>@endif</p>

                            <details class="edit">
                                <summary>Edit</summary>
                                <form method="POST" action="{{ route('owner.services.update', $service) }}" class="mt-1">
                                    @csrf
                                    @method('PUT')
                                    <div class="field">
                                        <label>Name</label>
                                        <input type="text" name="name" value="{{ $service->name }}" required>
                                    </div>
                                    <div class="field">
                                        <label>Description</label>
                                        <textarea name="description" style="min-height:70px">{{ $service->description }}</textarea>
                                    </div>
                                    <div class="field-row">
                                        <div class="field">
                                            <label>Price</label>
                                            <input type="number" name="price" value="{{ $service->price }}" min="0" step="0.01" required>
                                        </div>
                                        <div class="field">
                                            <label>Duration (min)</label>
                                            <input type="number" name="duration" value="{{ $service->duration }}" min="5" step="5" required>
                                        </div>
                                    </div>
                                    <button type="submit" class="btn btn--primary btn--sm">Save</button>
                                </form>
                            </details>
                        </div>

                        <form method="POST" action="{{ route('owner.services.destroy', $service) }}" onsubmit="return confirm('Remove this service?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">
                        <h3>No services yet</h3>
                        <p>Add your first service using the form.</p>
                    </div>
                @endforelse
            </section>

            <aside class="sticky">
                <form method="POST" action="{{ route('owner.services.store') }}" class="card">
                    @csrf
                    <h3>Add a service</h3>

                    <div class="field">
                        <label for="s-name">Name</label>
                        <input type="text" id="s-name" name="name" value="{{ old('name') }}" placeholder="e.g. Haircut &amp; style" required>
                    </div>
                    <div class="field">
                        <label for="s-description">Description</label>
                        <textarea id="s-description" name="description" style="min-height:70px">{{ old('description') }}</textarea>
                    </div>
                    <div class="field-row">
                        <div class="field">
                            <label for="s-price">Price ({{ config('salon.currency') }})</label>
                            <input type="number" id="s-price" name="price" value="{{ old('price') }}" min="0" step="0.01" required>
                        </div>
                        <div class="field">
                            <label for="s-duration">Minutes</label>
                            <input type="number" id="s-duration" name="duration" value="{{ old('duration', 30) }}" min="5" step="5" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Add service</button>
                </form>
            </aside>
        </div>
    </div>
@endsection
