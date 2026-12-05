@extends('layouts.app')

@section('title', 'Sign up — ' . config('app.name'))

@section('content')
    <div class="auth">
        <div class="auth__card card">
            <h1>Create your account</h1>
            <p class="muted">Join as a customer or list your salon.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="field">
                    <span class="label">I want to…</span>
                    <div class="segmented">
                        <label>
                            <input type="radio" name="role" value="customer" @checked(old('role', 'customer') === 'customer')>
                            <span>Book appointments</span>
                        </label>
                        <label>
                            <input type="radio" name="role" value="salon_owner" @checked(old('role') === 'salon_owner')>
                            <span>Manage a salon</span>
                        </label>
                    </div>
                </div>

                <div class="field">
                    <label for="name">Full name</label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autocomplete="name">
                </div>

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
                </div>

                <div class="field-row">
                    <div class="field">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label for="password_confirmation">Confirm</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" autocomplete="new-password">
                    </div>
                </div>
                <p class="hint" style="margin-top:-.6rem">At least 8 characters.</p>

                <button type="submit" class="btn btn--primary btn--block mt-2">Create account</button>
            </form>

            <p class="small muted mt-2 mb-0">Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        </div>
    </div>
@endsection
