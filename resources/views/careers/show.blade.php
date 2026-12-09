@extends('layouts.app')

@section('title', $job->title . ' at ' . $job->salon->name . ' | ' . config('app.name'))

@section('content')
    <div class="container">
        <div class="page-head" data-reveal>
            <div>
                <a href="{{ route('careers.index') }}" class="link small"><i class="ph-light ph-arrow-left" aria-hidden="true"></i> All roles</a>
                <h1 class="mt-1">{{ $job->title }}</h1>
                <p class="meta-row">
                    <a href="{{ route('salons.show', $job->salon) }}" class="link">{{ $job->salon->name }}</a>
                    <span>{{ $job->location ?: $job->salon->location }}</span>
                    <span>{{ $job->type_label }}</span>
                </p>
            </div>
            @unless ($job->is_open)
                <span class="badge badge--closed">Not hiring</span>
            @endunless
        </div>

        <div class="split">
            <div data-reveal-group>
                <div class="stats stats--3" data-reveal>
                    <div class="stat"><div class="stat__label">Salary</div><div class="stat__value stat__value--sm">{{ $job->salary_label }}</div></div>
                    <div class="stat"><div class="stat__label">Openings</div><div class="stat__value">{{ $job->openings }}</div></div>
                    <div class="stat"><div class="stat__label">Apply by</div><div class="stat__value stat__value--sm">{{ $job->closes_on ? $job->closes_on->format('M j, Y') : 'Open until filled' }}</div></div>
                </div>

                <section class="card mt-3" data-reveal>
                    <h3>About the role</h3>
                    <p class="prose">{{ $job->description }}</p>
                </section>

                @if ($job->requirements)
                    <section class="card mt-2" data-reveal>
                        <h3>What we look for</h3>
                        <p class="prose">{{ $job->requirements }}</p>
                    </section>
                @endif

                @if ($job->benefits)
                    <section class="card mt-2" data-reveal>
                        <h3>What you get</h3>
                        <p class="prose">{{ $job->benefits }}</p>
                    </section>
                @endif

                @if ($others->isNotEmpty())
                    <section class="mt-4" data-reveal>
                        <h3>Also hiring at {{ $job->salon->name }}</h3>
                        <div class="jobs">
                            @foreach ($others as $other)
                                <a href="{{ route('careers.show', $other) }}" class="bezel job spot">
                                    <div class="bezel__core job__core job__core--compact">
                                        <div class="job__main"><h3>{{ $other->title }}</h3><p class="meta-row"><span>{{ $other->type_label }}</span></p></div>
                                        <div class="job__side"><strong>{{ $other->salary_label }}</strong></div>
                                        <i class="ph-light ph-arrow-up-right job__arrow" aria-hidden="true"></i>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            <aside class="sticky" data-reveal>
                @if ($job->is_open)
                    <form method="POST" action="{{ route('careers.apply', $job) }}" enctype="multipart/form-data" class="card">
                        @csrf
                        <h3>Apply for this role</h3>
                        <p class="muted small">No account needed. {{ $job->salon->name }} reviews applications directly.</p>

                        <div class="field">
                            <label for="a-name">Full name</label>
                            <input type="text" id="a-name" name="name" value="{{ old('name', auth()->user()?->name) }}" required>
                        </div>
                        <div class="field">
                            <label for="a-email">Email</label>
                            <input type="email" id="a-email" name="email" value="{{ old('email', auth()->user()?->email) }}" required>
                        </div>
                        <div class="field">
                            <label for="a-phone">Phone</label>
                            <input type="tel" id="a-phone" name="phone" value="{{ old('phone') }}">
                        </div>
                        <div class="field">
                            <label for="a-message">Why you</label>
                            <textarea id="a-message" name="message" style="min-height:90px">{{ old('message') }}</textarea>
                        </div>
                        <div class="field">
                            <label for="a-cv">CV (PDF or Word, optional)</label>
                            <input type="file" id="a-cv" name="cv" accept=".pdf,.doc,.docx">
                            <p class="hint">Up to 4 MB.</p>
                        </div>
                        <button type="submit" class="btn btn--primary btn--block btn--icon">
                            Send application <span class="btn__icon"><i class="ph-light ph-paper-plane-tilt" aria-hidden="true"></i></span>
                        </button>
                    </form>
                @else
                    <div class="card empty">
                        <i class="ph-light ph-lock-simple" aria-hidden="true"></i>
                        <h3>Applications are closed</h3>
                        <p>This role is not taking applications.</p>
                        <a href="{{ route('careers.index') }}" class="btn btn--sm">See open roles</a>
                    </div>
                @endif
            </aside>
        </div>
    </div>
@endsection
