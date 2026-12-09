<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a href="{{ route('home') }}" class="brand">{{ config('app.name') }}<span class="brand__dot">.</span></a>
                <p>Find a salon, pick a time, and book it in a minute.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="{{ route('salons.index') }}">Find salons</a></li>
                    <li><a href="{{ route('careers.index') }}">Careers</a></li>
                    <li><a href="{{ route('home') }}#how">How it works</a></li>
                    <li><a href="{{ route('home') }}#faq">Questions</a></li>
                </ul>
            </div>
            <div>
                <h4>Customers</h4>
                <ul>
                    @auth
                        @if (auth()->user()->isOwner())
                            <li><a href="{{ route('owner.dashboard') }}">Dashboard</a></li>
                        @else
                            <li><a href="{{ route('customer.dashboard') }}">My bookings</a></li>
                        @endif
                        <li><a href="{{ route('notifications.index') }}">Alerts</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Log in</a></li>
                        <li><a href="{{ route('register') }}">Create account</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <h4>Salon owners</h4>
                <ul>
                    @guest
                        <li><a href="{{ route('register') }}">List your salon</a></li>
                    @endguest
                    <li><a href="{{ route('login') }}">Owner log in</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-base">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
            <span>Demo payments only. No real charges.</span>
        </div>
    </div>
</footer>
