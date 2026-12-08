@extends('layouts.app')

@section('title', $salon->name . ' | ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head">
            <div>
                <h1>{{ $salon->name }}</h1>
                <p class="row" style="gap:1rem">
                    <x-stars :rating="$avgRating" :count="$salon->reviews->count()" />
                    <span>{{ $salon->location }}</span>
                </p>
            </div>
            @if (auth()->guest() || auth()->user()->isCustomer())
                <a href="{{ route('booking.create', $salon) }}" class="btn btn--primary">Book an appointment</a>
            @endif
        </div>

        {{-- Gallery --}}
        @php($images = $salon->images->take(5))
        @if ($images->isEmpty())
            <div class="gallery gallery--single gallery--placeholder" aria-hidden="true">
                {{ mb_strtoupper(mb_substr($salon->name, 0, 1)) }}
            </div>
        @else
            <div class="gallery {{ $images->count() < 3 ? 'gallery--single' : '' }}">
                @foreach ($images as $image)
                    @if ($images->count() < 3 && ! $loop->first) @continue @endif
                    <div><img src="{{ $image->url }}" alt="{{ $salon->name }} photo {{ $loop->iteration }}"></div>
                @endforeach
            </div>
        @endif

        <div class="split mt-4">
            <div>
                @if ($salon->description)
                    <section>
                        <h2>About</h2>
                        <p>{!! nl2br(e($salon->description)) !!}</p>
                    </section>
                @endif

                <section class="mt-4" id="services">
                    <h2>Services</h2>
                    @forelse ($salon->services as $service)
                        <div class="service-row">
                            <div>
                                <h3>{{ $service->name }}</h3>
                                <p>{{ $service->duration }} min @if ($service->description)<span class="muted">, {{ $service->description }}</span> @endif</p>
                            </div>
                            <div class="row">
                                <strong><x-money :amount="$service->price" /></strong>
                                @if (auth()->guest() || auth()->user()->isCustomer())
                                    <a href="{{ route('booking.create', ['salon' => $salon, 'service' => $service->id]) }}" class="btn btn--ghost btn--sm">Book</a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <p class="muted">This salon hasn't listed any services yet.</p>
                    @endforelse
                </section>

                @if ($salon->employees->isNotEmpty())
                    <section class="mt-4">
                        <h2>The team</h2>
                        <div class="team">
                            @foreach ($salon->employees as $employee)
                                <div class="person">
                                    <div class="avatar">
                                        @if ($employee->photo_url)
                                            <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}">
                                        @else
                                            {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                        @endif
                                    </div>
                                    <strong>{{ $employee->name }}</strong>
                                    @if ($employee->role)<span class="muted small">{{ $employee->role }}</span>@endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                <section class="mt-4" id="reviews">
                    <h2>Reviews</h2>

                    @if ($canReview)
                        <form method="POST" action="{{ route('reviews.store', $salon) }}" class="card mb-0" style="margin-bottom:1.5rem">
                            @csrf
                            <h3>{{ $myReview ? 'Update your review' : 'Leave a review' }}</h3>
                            <div class="field">
                                <span class="label">Your rating</span>
                                <div class="star-input">
                                    @for ($i = 5; $i >= 1; $i--)
                                        <input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" @checked((int) old('rating', $myReview->rating ?? 0) === $i) required>
                                        <label for="star{{ $i }}" title="{{ $i }} {{ Str::plural('star', $i) }}">★</label>
                                    @endfor
                                </div>
                            </div>
                            <div class="field">
                                <label for="comment">Comment (optional)</label>
                                <textarea id="comment" name="comment" maxlength="1000">{{ old('comment', $myReview->comment ?? '') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn--primary btn--sm">{{ $myReview ? 'Update review' : 'Post review' }}</button>
                        </form>
                    @endif

                    @forelse ($salon->reviews as $review)
                        <article class="review">
                            <div class="review__head">
                                <div class="avatar avatar--sm">{{ $review->customer->initial }}</div>
                                <div>
                                    <strong>{{ $review->customer->name }}</strong>
                                    <div><x-stars :rating="$review->rating" /> <span class="muted small">{{ $review->created_at->format('M j, Y') }}</span></div>
                                </div>
                            </div>
                            @if ($review->comment)<p>{{ $review->comment }}</p>@endif
                        </article>
                    @empty
                        <p class="muted">No reviews yet. Reviews open up after a completed appointment.</p>
                    @endforelse
                </section>
            </div>

            <aside class="sticky">
                <div class="card">
                    <h3>Details</h3>
                    <ul class="info-list">
                        <li><span>Address</span><span>{{ $salon->location }}</span></li>
                        @if ($salon->phone)<li><span>Phone</span><span>{{ $salon->phone }}</span></li>@endif
                        @if ($salon->hours_label)<li><span>Hours</span><span>{{ $salon->hours_label }}</span></li>@endif
                        @if ($salon->weekly_closing)<li><span>Closed</span><span>{{ $salon->weekly_closing }}s</span></li>@endif
                    </ul>
                    @if (auth()->guest() || auth()->user()->isCustomer())
                        <a href="{{ route('booking.create', $salon) }}" class="btn btn--primary btn--block mt-2">Book an appointment</a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
