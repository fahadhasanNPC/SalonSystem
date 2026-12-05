@extends('layouts.app')

@section('title', 'Notifications — ' . config('app.name'))

@section('content')
    <div class="container container--narrow">
        <div class="page-head">
            <div><h1>Notifications</h1></div>
            @if (auth()->user()->unreadNotificationCount() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button class="btn btn--ghost btn--sm">Mark all as read</button>
                </form>
            @endif
        </div>

        <div class="card">
            @forelse ($notifications as $note)
                <div class="note-item {{ $note->is_read ? '' : 'is-unread' }}">
                    <div>
                        @unless ($note->is_read)<span class="dot"></span>@endunless
                        {{ $note->content }}
                        <small>{{ $note->created_at->diffForHumans() }}</small>
                    </div>
                    <form method="POST" action="{{ route('notifications.read', $note) }}" class="inline-form">
                        @csrf
                        <button class="btn btn--ghost btn--sm">{{ $note->url ? 'View' : 'Dismiss' }}</button>
                    </form>
                </div>
            @empty
                <div class="empty">
                    <h3>No notifications</h3>
                    <p>Booking updates and messages will show up here.</p>
                </div>
            @endforelse
        </div>

        {{ $notifications->links('pagination') }}
    </div>
@endsection
