@extends('layouts.app')

@section('title', 'Team | ' . config('app.name'))

@section('content')
    @include('owner._nav')

    <div class="container">
        <div class="page-head">
            <div>
                <h1>Your team</h1>
                <p>Staff shown on your public page.</p>
            </div>
        </div>

        <div class="split">
            <section class="card">
                @forelse ($employees as $employee)
                    <div class="service-row">
                        <div class="row">
                            <div class="avatar avatar--sm">
                                @if ($employee->photo_url)
                                    <img src="{{ $employee->photo_url }}" alt="{{ $employee->name }}">
                                @else
                                    {{ mb_strtoupper(mb_substr($employee->name, 0, 1)) }}
                                @endif
                            </div>
                            <div>
                                <h3>{{ $employee->name }}</h3>
                                <p>{{ $employee->role ?: 'Team member' }}</p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('owner.employees.destroy', $employee) }}" onsubmit="return confirm('Remove {{ e($employee->name) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn--danger btn--sm">Remove</button>
                        </form>
                    </div>
                @empty
                    <div class="empty">
                        <h3>No team members yet</h3>
                        <p>Add the people customers will meet.</p>
                    </div>
                @endforelse
            </section>

            <aside class="sticky">
                <form method="POST" action="{{ route('owner.employees.store') }}" enctype="multipart/form-data" class="card">
                    @csrf
                    <h3>Add a team member</h3>

                    <div class="field">
                        <label for="e-name">Name</label>
                        <input type="text" id="e-name" name="name" value="{{ old('name') }}" required>
                    </div>
                    <div class="field">
                        <label for="e-role">Role</label>
                        <input type="text" id="e-role" name="role" value="{{ old('role') }}" placeholder="e.g. Senior stylist">
                    </div>
                    <div class="field">
                        <label for="e-salary">Monthly salary ({{ config('salon.currency') }})</label>
                        <input type="number" id="e-salary" name="monthly_salary" value="{{ old('monthly_salary') }}" min="0" step="0.01">
                        <p class="hint">Optional. Used for payroll, never shown publicly.</p>
                    </div>
                    <div class="field">
                        <label for="e-image">Photo</label>
                        <input type="file" id="e-image" name="image" accept="image/*" data-compress>
                    </div>
                    <button type="submit" class="btn btn--primary btn--block">Add member</button>
                </form>
            </aside>
        </div>
    </div>
@endsection
