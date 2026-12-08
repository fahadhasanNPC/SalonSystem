@extends('layouts.app')

@section('title', config('app.name') . ' | Book beauty appointments online')

@section('content')
    {{-- Hero --}}
    <section class="hero">
        <div class="container hero__grid">
            <div>
                <h1 data-reveal>Book your next salon visit in a <em>minute.</em></h1>
                <p class="hero__lead" data-reveal style="--i:1">Compare salons, see real open times and reserve a slot.</p>

                <form action="{{ route('salons.index') }}" method="GET" class="searchbar" role="search" data-reveal style="--i:2">
                    <i class="ph-light ph-magnifying-glass" aria-hidden="true"></i>
                    <input type="search" name="search" placeholder="Salon name or area" aria-label="Search salons">
                    <button type="submit" class="btn btn--primary btn--icon" data-magnetic>
                        Search <span class="btn__icon"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
                    </button>
                </form>

                @if ($serviceNames->isNotEmpty())
                    <p class="hero__links" data-reveal style="--i:3">
                        Popular:
                        @foreach ($serviceNames->take(4) as $name)
                            <a class="link" href="{{ route('salons.index', ['service_type' => $name]) }}">{{ $name }}</a>@if (! $loop->last), @endif
                        @endforeach
                    </p>
                @endif
            </div>

            <div class="stage" data-reveal style="--i:2">
                @if ($spotlight)
                    <div class="bezel preview float">
                        <div class="bezel__core">
                            <div class="preview__media">
                                @if ($spotlight->cover_url)
                                    <img src="{{ $spotlight->cover_url }}" alt="{{ $spotlight->name }}">
                                @else
                                    <span class="preview__initial" aria-hidden="true">{{ mb_strtoupper(mb_substr($spotlight->name, 0, 1)) }}</span>
                                @endif
                            </div>
                            <div class="preview__body">
                                <div class="row row--between">
                                    <h3>{{ $spotlight->name }}</h3>
                                    <x-stars :rating="$spotlight->reviews_avg_rating ?? 0" :count="$spotlight->reviews_count" />
                                </div>
                                <p class="meta">{{ $spotlight->location }}</p>

                                @if ($spotlight->services->isNotEmpty())
                                    <ul class="preview__list">
                                        @foreach ($spotlight->services as $service)
                                            <li><span>{{ $service->name }}</span><strong><x-money :amount="$service->price" :decimals="0" /></strong></li>
                                        @endforeach
                                    </ul>
                                @endif

                                @if ($spotlight->nextSlots->isNotEmpty())
                                    <div class="preview__times">
                                        @foreach ($spotlight->nextSlots as $slot)
                                            <span>{{ $slot->date->format('D') }} {{ $slot->start_label }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                <a href="{{ route('salons.show', $spotlight) }}" class="btn btn--primary btn--block">View salon</a>
                            </div>
                        </div>
                    </div>

                    @if ($others)
                        <div class="bezel preview preview--back float float--slow" aria-hidden="true">
                            <div class="bezel__core">
                                <div class="preview__media">
                                    @if ($others->cover_url)
                                        <img src="{{ $others->cover_url }}" alt="">
                                    @else
                                        <span class="preview__initial">{{ mb_strtoupper(mb_substr($others->name, 0, 1)) }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @else
                    <div class="bezel preview">
                        <div class="bezel__core">
                            <div class="empty">
                                <i class="ph-light ph-storefront" aria-hidden="true"></i>
                                <h3>No salons yet</h3>
                                <p>Be the first to list one.</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Stats (real counts) --}}
    <section class="container">
        <div class="statline" data-reveal-group>
            <div data-reveal>
                <div class="statline__num" data-count="{{ $stats['salons'] }}">{{ $stats['salons'] }}</div>
                <div class="statline__label">Salons listed</div>
            </div>
            <div data-reveal>
                <div class="statline__num" data-count="{{ $stats['services'] }}">{{ $stats['services'] }}</div>
                <div class="statline__label">Services to book</div>
            </div>
            <div data-reveal>
                <div class="statline__num" data-count="{{ $stats['booked'] }}">{{ $stats['booked'] }}</div>
                <div class="statline__label">Visits completed</div>
            </div>
        </div>
    </section>

    {{-- Services marquee --}}
    @if ($serviceNames->count() >= 4)
        <div class="marquee" aria-hidden="true">
            <div class="marquee__track">
                @foreach ([1, 2] as $pass)
                    @foreach ($serviceNames as $name)
                        <span class="marquee__item">{{ $name }}</span>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif

    {{-- How it works --}}
    <section class="section" id="how">
        <div class="container how">
            <div class="how__head" data-reveal>
                <h2>Three steps to a fresh look.</h2>
                <p>No calls, no waiting. Pick what you want and the salon confirms.</p>
            </div>
            <div data-reveal-group>
                <div class="how__row" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-magnifying-glass" aria-hidden="true"></i></span>
                    <div>
                        <h3>Discover</h3>
                        <p>Search by name or area and filter by the service you want.</p>
                    </div>
                </div>
                <div class="how__row" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-calendar-check" aria-hidden="true"></i></span>
                    <div>
                        <h3>Choose a time</h3>
                        <p>See real availability and pick a slot that fits your day.</p>
                    </div>
                </div>
                <div class="how__row" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-sparkle" aria-hidden="true"></i></span>
                    <div>
                        <h3>Show up</h3>
                        <p>Get confirmation from the salon. Pay a small deposit to save 5%.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Featured salons --}}
    @if ($featured->isNotEmpty())
        <section class="section section--alt">
            <div class="container section-head" data-reveal>
                <div class="row row--between">
                    <h2 class="mb-0">Featured salons</h2>
                    <a href="{{ route('salons.index') }}" class="btn btn--ghost btn--sm">View all</a>
                </div>
            </div>
            <div class="rail-wrap">
                <div class="rail">
                    @foreach ($featured as $salon)
                        <x-salon-card :salon="$salon" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Why --}}
    <section class="section">
        <div class="container">
            <div class="section-head" data-reveal>
                <h2>Built around your time.</h2>
            </div>
            <div class="bento" data-reveal-group>
                <div class="tile tile--double tile--accent" data-reveal>
                    <div class="tile__big">5%</div>
                    <div>
                        <h3>Off with a deposit</h3>
                        <p>Pay 3% up front to hold your slot and take 5% off the price.</p>
                    </div>
                </div>
                <div class="tile" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-clock" aria-hidden="true"></i></span>
                    <div>
                        <h3>Real availability</h3>
                        <p>Only open times are shown.</p>
                    </div>
                </div>
                <div class="tile" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-star" aria-hidden="true"></i></span>
                    <div>
                        <h3>Honest reviews</h3>
                        <p>From completed visits.</p>
                    </div>
                </div>
                <div class="tile tile--double tile--dots" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-chat-circle-dots" aria-hidden="true"></i></span>
                    <div>
                        <h3>Message your salon</h3>
                        <p>Ask a question on any booking and get an alert when they reply.</p>
                    </div>
                </div>
                <div class="tile tile--double" data-reveal>
                    <span class="icon-tile"><i class="ph-light ph-bell" aria-hidden="true"></i></span>
                    <div>
                        <h3>Stay in the loop</h3>
                        <p>Alerts for every confirmation and change.</p>
                    </div>
                </div>
                @guest
                    <div class="tile tile--wide" data-reveal>
                        <div>
                            <h3>Run a salon?</h3>
                            <p>List your services, set your hours and let customers book online.</p>
                        </div>
                        <a href="{{ route('register') }}" class="btn btn--primary btn--lg btn--icon">
                            List your salon <span class="btn__icon"><i class="ph-light ph-arrow-up-right" aria-hidden="true"></i></span>
                        </a>
                    </div>
                @endguest
            </div>
        </div>
    </section>

    {{-- Reviews (only real ones) --}}
    @if ($reviews->isNotEmpty())
        <section class="section section--alt">
            <div class="container">
                <div class="section-head" data-reveal>
                    <h2>What customers say.</h2>
                </div>
                <div class="quotes" data-reveal-group>
                    @foreach ($reviews as $review)
                        <div class="bezel" data-reveal>
                            <div class="bezel__core quote">
                                <x-stars :rating="$review->rating" />
                                <blockquote>{{ $review->comment }}</blockquote>
                                <div class="quote__who">
                                    <span class="avatar avatar--sm">{{ $review->customer?->initial }}</span>
                                    <div>
                                        <strong>{{ $review->customer?->name }}</strong>
                                        <span class="muted small">{{ $review->salon?->name }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- FAQ --}}
    <section class="section" id="faq">
        <div class="container">
            <div class="section-head" data-reveal style="margin-inline:auto;text-align:center">
                <h2>Questions, answered.</h2>
            </div>
            <div class="faq" data-reveal>
                <details>
                    <summary>How does the deposit work? <i class="ph-light ph-plus" aria-hidden="true"></i></summary>
                    <p>Pay 3% of the service price when you book and you get 5% off the total. It is optional.</p>
                </details>
                <details>
                    <summary>Can I cancel a booking? <i class="ph-light ph-plus" aria-hidden="true"></i></summary>
                    <p>Yes. Pending and confirmed bookings can be cancelled from your bookings page, and the slot opens up again.</p>
                </details>
                <details>
                    <summary>Are payments real? <i class="ph-light ph-plus" aria-hidden="true"></i></summary>
                    <p>No. Checkout is a demo, so no money moves.</p>
                </details>
                <details>
                    <summary>How do I list my salon? <i class="ph-light ph-plus" aria-hidden="true"></i></summary>
                    <p>Create a salon owner account, add your services and team, then publish time slots.</p>
                </details>
            </div>
        </div>
    </section>
@endsection
