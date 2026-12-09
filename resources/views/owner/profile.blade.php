@extends('layouts.app')

@section('title', 'Salon profile | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container container--narrow">
        <div class="page-head">
            <div>
                <h1>Salon profile</h1>
                <p>This is what customers see on your public page.</p>
            </div>
        </div>

        <form method="POST" action="{{ route('owner.profile.update') }}" enctype="multipart/form-data" class="card">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Salon name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $salon->name) }}" required>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description">{{ old('description', $salon->description) }}</textarea>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="location">Address / area</label>
                    <input type="text" id="location" name="location" value="{{ old('location', $salon->location) }}" required>
                </div>
                <div class="field">
                    <label for="phone">Phone</label>
                    <input type="tel" id="phone" name="phone" value="{{ old('phone', $salon->phone) }}">
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="opening_time">Opens</label>
                    <input type="time" id="opening_time" name="opening_time" value="{{ old('opening_time', $salon->opening_time) }}">
                </div>
                <div class="field">
                    <label for="closing_time">Closes</label>
                    <input type="time" id="closing_time" name="closing_time" value="{{ old('closing_time', $salon->closing_time) }}">
                </div>
            </div>

            <div class="field">
                <label for="weekly_closing">Weekly day off</label>
                <select id="weekly_closing" name="weekly_closing">
                    <option value="">Open every day</option>
                    @foreach ($weekdays as $day)
                        <option value="{{ $day }}" @selected(old('weekly_closing', $salon->weekly_closing) === $day)>{{ $day }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="salon_images">Add photos</label>
                <input type="file" id="salon_images" name="salon_images[]" accept="image/*" multiple data-compress>
                <p class="hint">JPG, PNG or WebP, up to 4 MB each. The first photo is your cover image.</p>
            </div>

            <button type="submit" class="btn btn--primary">Save changes</button>
        </form>

        @if ($salon->images->isNotEmpty())
            <div class="card mt-3">
                <h3>Your photos</h3>
                <div class="thumbs">
                    @foreach ($salon->images as $image)
                        <div class="thumb">
                            <img src="{{ $image->url }}" alt="Salon photo {{ $loop->iteration }}">
                            <form method="POST" action="{{ route('owner.images.destroy', $image) }}" onsubmit="return confirm('Remove this photo?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Remove photo">&times;</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endsection
