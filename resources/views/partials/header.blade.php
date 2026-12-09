<header class="site-header">
    <div class="site-header__inner">
        <a href="{{ route('home') }}" class="brand">{{ config('app.name') }}<span class="brand__dot">.</span></a>

        <button type="button" class="nav-toggle" data-nav-toggle aria-label="Toggle menu" aria-expanded="false"><span class="nav-toggle__bar"></span><span class="nav-toggle__bar"></span></button>

        <nav class="nav" data-nav aria-label="Main">
            <a href="{{ route('salons.index') }}" @class(['is-active' => request()->routeIs('salons.*')])>Find salons</a>
            <a href="{{ route('careers.index') }}" @class(['is-active' => request()->routeIs('careers.*')])>Careers</a>

            @auth
                @php($unread = auth()->user()->unreadNotificationCount())

                @if (auth()->user()->isOwner())
                    <a href="{{ route('owner.dashboard') }}" @class(['is-active' => request()->routeIs('owner.*')])>Dashboard</a>
                @else
                    <a href="{{ route('customer.dashboard') }}" @class(['is-active' => request()->routeIs('customer.*')])>My bookings</a>
                @endif

                <a href="{{ route('notifications.index') }}" @class(['is-active' => request()->routeIs('notifications.*')])>
                    Alerts @if ($unread > 0)<span class="count">{{ $unread }}</span>@endif
                </a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-link-btn">Log out</button>
                </form>
            @else
                <a href="{{ route('login') }}">Log in</a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--sm">Sign up</a>
            @endauth
        </nav>
    </div>
</header>
