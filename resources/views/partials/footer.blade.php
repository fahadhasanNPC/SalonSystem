<footer class="site-footer">
    <div class="container site-footer__inner">
        <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
        <span>
            <a href="{{ route('salons.index') }}">Find salons</a>
            @guest
                <a href="{{ route('register') }}">List your salon</a>
            @endguest
        </span>
    </div>
</footer>
