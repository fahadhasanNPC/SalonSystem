@extends('layouts.app')

@section('title', 'Applicants | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <a href="{{ route('owner.jobs.index') }}" class="link small"><i class="ph-light ph-arrow-left" aria-hidden="true"></i> All roles</a>
                <h1 class="mt-1">{{ $job->title }}</h1>
                <p>{{ $counts->sum() }} {{ \Illuminate\Support\Str::plural('applicant', $counts->sum()) }}. <span class="badge badge--{{ $job->status }}">{{ $job->status }}</span></p>
            </div>
            <a href="{{ route('owner.jobs.edit', $job) }}" class="btn btn--sm">Edit role</a>
        </div>

        <nav class="tabs" style="padding-top:0" aria-label="Filter applicants">
            <a href="{{ route('owner.jobs.applicants', $job) }}" @class(['is-active' => ! $status])>All ({{ $counts->sum() }})</a>
            @foreach (\App\Models\JobApplication::STATUSES as $s)
                <a href="{{ route('owner.jobs.applicants', [$job, 'status' => $s]) }}" @class(['is-active' => $status === $s])>{{ ucfirst($s) }} ({{ $counts[$s] ?? 0 }})</a>
            @endforeach
        </nav>

        <div class="mt-3">
            @forelse ($applications as $app)
                <article class="card mb-applicant">
                    <div class="card__head">
                        <div class="row">
                            <span class="avatar avatar--sm" aria-hidden="true">{{ mb_strtoupper(mb_substr($app->name, 0, 1)) }}</span>
                            <div>
                                <h3 class="mb-0">{{ $app->name }}</h3>
                                <p class="meta-row">
                                    <a href="mailto:{{ $app->email }}" class="link">{{ $app->email }}</a>
                                    @if ($app->phone)<span>{{ $app->phone }}</span>@endif
                                    <span>Applied {{ $app->created_at->diffForHumans() }}</span>
                                </p>
                            </div>
                        </div>
                        <span class="badge badge--{{ $app->status }}">{{ $app->status }}</span>
                    </div>

                    @if ($app->message)
                        <p class="prose">{{ $app->message }}</p>
                    @endif

                    <div class="row mt-2">
                        @if ($app->cv_path)
                            <a href="{{ route('owner.applicants.cv', $app) }}" class="btn btn--sm btn--icon">Download CV <span class="btn__icon"><i class="ph-light ph-download-simple" aria-hidden="true"></i></span></a>
                        @endif

                        @if ($app->status !== 'hired')
                            <details class="edit">
                                <summary>Review</summary>
                                <form method="POST" action="{{ route('owner.applicants.update', $app) }}">
                                    @csrf
                                    @method('PUT')
                                    <div class="field">
                                        <label for="st-{{ $app->id }}">Stage</label>
                                        <select id="st-{{ $app->id }}" name="status">
                                            @foreach (['new', 'shortlisted', 'interview', 'rejected'] as $s)
                                                <option value="{{ $s }}" @selected($app->status === $s)>{{ ucfirst($s) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="field">
                                        <label for="nt-{{ $app->id }}">Private note</label>
                                        <textarea id="nt-{{ $app->id }}" name="owner_note" style="min-height:70px">{{ $app->owner_note }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn--primary btn--sm">Save</button>
                                </form>
                            </details>

                            <details class="edit">
                                <summary>Hire</summary>
                                <form method="POST" action="{{ route('owner.applicants.hire', $app) }}">
                                    @csrf
                                    <div class="field-row">
                                        <div class="field">
                                            <label for="hs-{{ $app->id }}">Monthly salary ({{ config('salon.currency') }})</label>
                                            <input type="number" id="hs-{{ $app->id }}" name="monthly_salary" min="0" step="0.01" value="{{ $job->salary_max ?? $job->salary_min }}" required>
                                        </div>
                                        <div class="field">
                                            <label for="hj-{{ $app->id }}">Start date</label>
                                            <input type="date" id="hj-{{ $app->id }}" name="joined_on" value="{{ now()->format('Y-m-d') }}" required>
                                        </div>
                                    </div>
                                    <p class="hint">Adds {{ $app->name }} to your team and to payroll.</p>
                                    <button type="submit" class="btn btn--primary btn--sm">Confirm hire</button>
                                </form>
                            </details>
                        @else
                            <a href="{{ route('owner.payroll.index') }}" class="link">On your team, see payroll</a>
                        @endif
                    </div>

                    @if ($app->owner_note && $app->status !== 'hired')
                        <p class="muted small mt-2">Note: {{ $app->owner_note }}</p>
                    @endif
                </article>
            @empty
                <div class="empty card">
                    <i class="ph-light ph-users-three" aria-hidden="true"></i>
                    <h3>No applicants here yet</h3>
                    <p>Applications to this role will appear here.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
