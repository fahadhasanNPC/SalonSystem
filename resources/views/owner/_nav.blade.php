<div class="container">
    <nav class="tabs" aria-label="Salon management">
        <a href="{{ route('owner.dashboard') }}" @class(['is-active' => request()->routeIs('owner.dashboard')])>Overview</a>
        <a href="{{ route('owner.profile') }}" @class(['is-active' => request()->routeIs('owner.profile')])>Salon profile</a>
        <a href="{{ route('owner.services.index') }}" @class(['is-active' => request()->routeIs('owner.services.*')])>Services</a>
        <a href="{{ route('owner.employees.index') }}" @class(['is-active' => request()->routeIs('owner.employees.*')])>Team</a>
        <a href="{{ route('owner.timeslots.index') }}" @class(['is-active' => request()->routeIs('owner.timeslots.*')])>Availability</a>
        <a href="{{ route('owner.jobs.index') }}" @class(['is-active' => request()->routeIs('owner.jobs.*') || request()->routeIs('owner.applicants.*')])>Hiring</a>
        <a href="{{ route('owner.payroll.index') }}" @class(['is-active' => request()->routeIs('owner.payroll.*')])>Payroll</a>
    </nav>
</div>
