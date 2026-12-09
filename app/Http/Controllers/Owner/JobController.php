<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        $jobs = $salon->jobPostings()
            ->withCount([
                'applications',
                'applications as new_count' => fn ($q) => $q->where('status', 'new'),
                'applications as hired_count' => fn ($q) => $q->where('status', 'hired'),
            ])
            ->latest()
            ->get();

        return view('owner.jobs.index', compact('salon', 'jobs'));
    }

    public function create(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);

        return view('owner.jobs.form', ['salon' => $salon, 'job' => new JobPosting(['location' => $salon->location, 'openings' => 1, 'status' => 'open'])]);
    }

    public function store(Request $request)
    {
        $salon = $request->user()->salon ?? abort(404);
        $job = $salon->jobPostings()->create($this->validated($request));

        return redirect()->route('owner.jobs.index')->with('success', "'{$job->title}' saved.");
    }

    public function edit(Request $request, JobPosting $job)
    {
        $salon = $this->own($request, $job);

        return view('owner.jobs.form', compact('salon', 'job'));
    }

    public function update(Request $request, JobPosting $job)
    {
        $this->own($request, $job);
        $job->update($this->validated($request));

        return redirect()->route('owner.jobs.index')->with('success', 'Listing updated.');
    }

    /** Open or close hiring for one role without editing it. */
    public function toggle(Request $request, JobPosting $job)
    {
        $this->own($request, $job);
        $job->update(['status' => $job->status === 'open' ? 'closed' : 'open']);

        return back()->with('success', $job->status === 'open' ? 'Hiring reopened.' : 'Hiring closed.');
    }

    public function destroy(Request $request, JobPosting $job)
    {
        $this->own($request, $job);

        foreach ($job->applications as $application) {
            if ($application->cv_path) {
                Storage::delete($application->cv_path);
            }
        }
        $job->delete();

        return redirect()->route('owner.jobs.index')->with('success', 'Listing deleted.');
    }

    private function own(Request $request, JobPosting $job)
    {
        $salon = $request->user()->salon ?? abort(404);
        abort_unless($job->salon_id === $salon->id, 403);

        return $salon;
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'employment_type' => ['required', Rule::in(array_keys(JobPosting::TYPES))],
            'location' => ['nullable', 'string', 'max:200'],
            'salary_min' => ['nullable', 'numeric', 'min:0', 'max:99999999'],
            'salary_max' => ['nullable', 'numeric', 'min:0', 'max:99999999', 'gte:salary_min'],
            'openings' => ['required', 'integer', 'min:1', 'max:99'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['nullable', 'string', 'max:3000'],
            'benefits' => ['nullable', 'string', 'max:3000'],
            'closes_on' => ['nullable', 'date', 'after_or_equal:today'],
            'status' => ['required', Rule::in(['open', 'closed', 'draft'])],
        ]);
    }
}
