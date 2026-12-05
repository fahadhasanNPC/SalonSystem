@extends('layouts.app')

@section('title', 'Log in — ' . config('app.name'))

@section('content')
    <div class="auth">
        <div class="auth__card card">
            <h1>Welcome back</h1>
            <p class="muted">Log in to manage your bookings.</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
                </div>

                <div class="field">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password">
                </div>

                <div class="field">
                    <label class="check">
                        <input type="checkbox" name="remember" value="1">
                        <span>Keep me logged in</span>
                    </label>
                </div>

                <button type="submit" class="btn btn--primary btn--block">Log in</button>
            </form>

            <p class="small muted mt-2 mb-0">New here? <a href="{{ route('register') }}">Create an account</a></p>
        </div>
    </div>
@endsection
