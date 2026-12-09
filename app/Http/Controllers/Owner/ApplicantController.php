<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\JobApplication;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ApplicantController extends Controller
{
    public function index(Request $request, JobPosting $job)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($job->salon_id === $salon->id, 403);

        $status = $request->query('status');

        $applications = $job->applications()
            ->when(in_array($status, JobApplication::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        return view('owner.jobs.applicants', [
            'salon' => $salon,
            'job' => $job,
            'applications' => $applications,
            'counts' => $job->applications()->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status'),
            'status' => $status,
        ]);
    }

    public function update(Request $request, JobApplication $application)
    {
        $this->own($request, $application);

        $data = $request->validate([
            'status' => ['required', Rule::in(['new', 'shortlisted', 'interview', 'rejected'])],
            'owner_note' => ['nullable', 'string', 'max:1000'],
        ]);

        abort_if($application->status === 'hired', 403, 'Already hired.');

        $application->update($data);

        return back()->with('success', 'Applicant updated.');
    }

    /** Turn an applicant into a team member with a salary, so payroll picks them up. */
    public function hire(Request $request, JobApplication $application)
    {
        $salon = $this->own($request, $application);

        $data = $request->validate([
            'monthly_salary' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'joined_on' => ['required', 'date'],
        ]);

        if ($application->status === 'hired') {
            return back()->with('error', 'This applicant is already hired.');
        }

        DB::transaction(function () use ($application, $salon, $data) {
            $employee = $salon->employees()->create([
                'name' => $application->name,
                'role' => $application->job->title,
                'monthly_salary' => $data['monthly_salary'],
                'joined_on' => $data['joined_on'],
                'is_active' => true,
            ]);

            $application->update(['status' => 'hired', 'employee_id' => $employee->id]);
        });

        return back()->with('success', "{$application->name} added to your team. They will appear in payroll.");
    }

    public function cv(Request $request, JobApplication $application)
    {
        $this->own($request, $application);
        abort_unless($application->cv_path && Storage::exists($application->cv_path), 404);

        return Storage::download($application->cv_path, 'cv-' . str($application->name)->slug() . '.' . pathinfo($application->cv_path, PATHINFO_EXTENSION));
    }

    private function own(Request $request, JobApplication $application)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($application->job->salon_id === $salon->id, 403);

        return $salon;
    }
}
