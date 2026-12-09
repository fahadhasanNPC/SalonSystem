@extends('layouts.app')

@section('title', 'Careers | ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head" data-reveal>
            <div>
                <h1>Careers</h1>
                <p>{{ $jobs->total() }} open {{ \Illuminate\Support\Str::plural('role', $jobs->total()) }} across {{ $hiringSalons->count() }} {{ \Illuminate\Support\Str::plural('salon', $hiringSalons->count()) }}. Each salon hires on its own.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('careers.index') }}" class="filters" role="search" data-reveal>
            <div class="field">
                <label for="c-search">Search</label>
                <input type="search" id="c-search" name="search" value="{{ request('search') }}" placeholder="Role, salon or area">
            </div>
            <div class="field">
                <label for="c-salon">Salon</label>
                <select id="c-salon" name="salon">
                    <option value="">All salons</option>
                    @foreach ($hiringSalons as $s)
                        <option value="{{ $s->id }}" @selected((int) request('salon') === $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="c-type">Type</label>
                <select id="c-type" name="type">
                    <option value="">Any type</option>
                    @foreach ($types as $key => $label)
                        <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn--primary">Filter</button>
        </form>

        <div class="jobs mt-3" data-reveal-group>
            @forelse ($jobs as $job)
                <a href="{{ route('careers.show', $job) }}" class="bezel job spot" data-reveal>
                    <div class="bezel__core job__core">
                        <span class="avatar avatar--sm" aria-hidden="true">{{ mb_strtoupper(mb_substr($job->salon->name, 0, 1)) }}</span>
                        <div class="job__main">
                            <h3>{{ $job->title }}</h3>
                            <p class="meta-row">
                                <span>{{ $job->salon->name }}</span>
                                <span>{{ $job->location ?: $job->salon->location }}</span>
                                <span>{{ $job->type_label }}</span>
                            </p>
                        </div>
                        <div class="job__side">
                            <strong>{{ $job->salary_label }}</strong>
                            <span class="muted small">{{ $job->openings }} {{ \Illuminate\Support\Str::plural('opening', $job->openings) }}, posted {{ $job->created_at->diffForHumans() }}</span>
                        </div>
                        <i class="ph-light ph-arrow-up-right job__arrow" aria-hidden="true"></i>
                    </div>
                </a>
            @empty
                <div class="empty card">
                    <i class="ph-light ph-briefcase" aria-hidden="true"></i>
                    <h3>No open roles right now</h3>
                    <p>Try clearing your filters, or check back soon.</p>
                </div>
            @endforelse
        </div>

        {{ $jobs->links('pagination') }}
    </div>
@endsection
