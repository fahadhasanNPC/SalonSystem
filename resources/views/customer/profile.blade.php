@extends('layouts.app')

@section('title', 'Edit profile | ' . config('app.name'))

@section('content')
    <div class="container container--narrow">
        <div class="page-head">
            <div><h1>Your profile</h1></div>
            <a href="{{ route('customer.dashboard') }}" class="btn btn--ghost btn--sm">&larr; Back</a>
        </div>

        <form method="POST" action="{{ route('customer.profile.update') }}" enctype="multipart/form-data" class="card">
            @csrf
            @method('PUT')

            <div class="row" style="margin-bottom:1.25rem">
                <div class="avatar" style="margin:0">
                    @if ($user->avatar_url)
                        <img src="{{ $user->avatar_url }}" alt="Your photo">
                    @else
                        {{ $user->initial }}
                    @endif
                </div>
                <div style="flex:1;min-width:200px">
                    <label for="profile_picture">Profile photo</label>
                    <input type="file" id="profile_picture" name="profile_picture" accept="image/*" data-compress>
                </div>
            </div>

            <div class="field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" value="{{ $user->email }}" disabled>
            </div>

            <hr style="border:0;border-top:1px solid var(--line);margin:1.5rem 0">
            <h3>Change password</h3>
            <p class="muted small">Leave blank to keep your current password.</p>

            <div class="field">
                <label for="current_password">Current password</label>
                <input type="password" id="current_password" name="current_password" autocomplete="current-password">
            </div>
            <div class="field-row">
                <div class="field">
                    <label for="password">New password</label>
                    <input type="password" id="password" name="password" minlength="8" autocomplete="new-password">
                </div>
                <div class="field">
                    <label for="password_confirmation">Confirm new password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password">
                </div>
            </div>

            <button type="submit" class="btn btn--primary">Save changes</button>
        </form>
    </div>
@endsection
