@extends('layouts.app')

@section('title', 'Hiring | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>Hiring</h1>
                <p>Roles you post appear on the public careers page.</p>
            </div>
            <a href="{{ route('owner.jobs.create') }}" class="btn btn--primary btn--icon">New role <span class="btn__icon"><i class="ph-light ph-plus" aria-hidden="true"></i></span></a>
        </div>

        <div class="stats stats--3">
            <div class="stat"><div class="stat__label">Open roles</div><div class="stat__value">{{ $jobs->filter->is_open->count() }}</div></div>
            <div class="stat"><div class="stat__label">New applicants</div><div class="stat__value">{{ $jobs->sum('new_count') }}</div></div>
            <div class="stat"><div class="stat__label">Hired</div><div class="stat__value">{{ $jobs->sum('hired_count') }}</div></div>
        </div>

        <section class="card card--flush mt-3">
            @if ($jobs->isEmpty())
                <div class="empty">
                    <i class="ph-light ph-briefcase" aria-hidden="true"></i>
                    <h3>No roles yet</h3>
                    <p>Post your first role and applicants will show up here.</p>
                </div>
            @else
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr><th>Role</th><th>Status</th><th>Salary</th><th>Applicants</th><th></th></tr>
                        </thead>
                        <tbody>
                            @foreach ($jobs as $job)
                                <tr>
                                    <td>
                                        <strong>{{ $job->title }}</strong>
                                        <div class="muted small">{{ $job->type_label }}, {{ $job->openings }} {{ \Illuminate\Support\Str::plural('opening', $job->openings) }}</div>
                                    </td>
                                    <td>
                                        @if ($job->status === 'open' && ! $job->is_open)
                                            <span class="badge badge--closed">expired</span>
                                        @else
                                            <span class="badge badge--{{ $job->status }}">{{ $job->status }}</span>
                                        @endif
                                    </td>
                                    <td class="nowrap">{{ $job->salary_label }}</td>
                                    <td>
                                        <a href="{{ route('owner.jobs.applicants', $job) }}" class="link">{{ $job->applications_count }} total</a>
                                        @if ($job->new_count)<span class="count">{{ $job->new_count }}</span>@endif
                                    </td>
                                    <td class="right nowrap">
                                        <a href="{{ route('owner.jobs.edit', $job) }}" class="btn btn--sm">Edit</a>
                                        <form method="POST" action="{{ route('owner.jobs.toggle', $job) }}" class="inline-form">
                                            @csrf
                                            <button type="submit" class="btn btn--sm">{{ $job->status === 'open' ? 'Close' : 'Reopen' }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('owner.jobs.destroy', $job) }}" class="inline-form" onsubmit="return confirm('Delete this listing and all its applicants?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn--sm btn--danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
@endsection
