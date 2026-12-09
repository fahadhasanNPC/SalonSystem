@extends('layouts.app')

@section('title', ($job->exists ? 'Edit role' : 'New role') . ' | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container container--narrow">
        <div class="page-head">
            <div>
                <h1>{{ $job->exists ? 'Edit role' : 'New role' }}</h1>
                <p>This is what applicants see on the careers page.</p>
            </div>
        </div>

        <form method="POST" action="{{ $job->exists ? route('owner.jobs.update', $job) : route('owner.jobs.store') }}" class="card">
            @csrf
            @if ($job->exists) @method('PUT') @endif

            <div class="field">
                <label for="j-title">Job title</label>
                <input type="text" id="j-title" name="title" value="{{ old('title', $job->title) }}" placeholder="e.g. Senior hair stylist" required>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="j-type">Type</label>
                    <select id="j-type" name="employment_type">
                        @foreach (\App\Models\JobPosting::TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('employment_type', $job->employment_type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="j-openings">Openings</label>
                    <input type="number" id="j-openings" name="openings" value="{{ old('openings', $job->openings) }}" min="1" max="99" required>
                </div>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="j-min">Salary from ({{ config('salon.currency') }} a month)</label>
                    <input type="number" id="j-min" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}" min="0" step="1">
                </div>
                <div class="field">
                    <label for="j-max">Salary up to</label>
                    <input type="number" id="j-max" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}" min="0" step="1">
                </div>
            </div>
            <p class="hint" style="margin-top:-.5rem">Leave both empty to show "Salary to be discussed".</p>

            <div class="field mt-2">
                <label for="j-location">Location</label>
                <input type="text" id="j-location" name="location" value="{{ old('location', $job->location) }}">
            </div>

            <div class="field">
                <label for="j-description">About the role</label>
                <textarea id="j-description" name="description" required>{{ old('description', $job->description) }}</textarea>
            </div>
            <div class="field">
                <label for="j-requirements">What you look for</label>
                <textarea id="j-requirements" name="requirements" style="min-height:90px">{{ old('requirements', $job->requirements) }}</textarea>
            </div>
            <div class="field">
                <label for="j-benefits">What you offer</label>
                <textarea id="j-benefits" name="benefits" style="min-height:90px">{{ old('benefits', $job->benefits) }}</textarea>
            </div>

            <div class="field-row">
                <div class="field">
                    <label for="j-closes">Apply by (optional)</label>
                    <input type="date" id="j-closes" name="closes_on" value="{{ old('closes_on', $job->closes_on?->format('Y-m-d')) }}">
                </div>
                <div class="field">
                    <label for="j-status">Status</label>
                    <select id="j-status" name="status">
                        @foreach (['open' => 'Open, visible to everyone', 'draft' => 'Draft, only you', 'closed' => 'Closed'] as $key => $label)
                            <option value="{{ $key }}" @selected(old('status', $job->status) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row">
                <button type="submit" class="btn btn--primary">{{ $job->exists ? 'Save changes' : 'Create role' }}</button>
                <a href="{{ route('owner.jobs.index') }}" class="btn btn--ghost">Cancel</a>
            </div>
        </form>
    </div>
@endsection
