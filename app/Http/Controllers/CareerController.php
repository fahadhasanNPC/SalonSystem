<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobPosting;
use App\Models\Salon;
use App\Models\UserNotification;
use Illuminate\Http\Request;

class CareerController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobPosting::query()
            ->open()
            ->with('salon')
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%' . $request->string('search')->trim() . '%';
                $q->where(function ($q) use ($term) {
                    $q->where('title', 'like', $term)
                        ->orWhere('location', 'like', $term)
                        ->orWhereHas('salon', fn ($s) => $s->where('name', 'like', $term));
                });
            })
            ->when($request->filled('type') && isset(JobPosting::TYPES[$request->type]),
                fn ($q) => $q->where('employment_type', $request->type))
            ->when($request->filled('salon'), fn ($q) => $q->where('salon_id', (int) $request->salon))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $hiringSalons = Salon::whereHas('jobPostings', fn ($q) => $q->open())->orderBy('name')->get(['id', 'name']);

        return view('careers.index', [
            'jobs' => $jobs,
            'types' => JobPosting::TYPES,
            'hiringSalons' => $hiringSalons,
        ]);
    }

    public function show(JobPosting $job)
    {
        // Drafts are only visible to their owner; closed roles stay readable but cannot be applied to.
        abort_if($job->status === 'draft', 404);

        $job->load('salon');

        return view('careers.show', [
            'job' => $job,
            'others' => JobPosting::open()->where('salon_id', $job->salon_id)->whereKeyNot($job->id)->limit(3)->get(),
        ]);
    }

    public function apply(Request $request, JobPosting $job)
    {
        abort_unless($job->is_open, 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:2000'],
            'cv' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:4096'],
        ], [
            'cv.uploaded' => 'The CV could not be uploaded. It may be larger than the server allows (' . ini_get('upload_max_filesize') . ').',
        ]);

        if ($job->applications()->where('email', $data['email'])->exists()) {
            return back()->withInput()->withErrors(['email' => 'You have already applied for this role with this email.']);
        }

        $application = $job->applications()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'cv_path' => $request->hasFile('cv') ? $request->file('cv')->store('applications') : null,
        ]);

        UserNotification::send(
            $job->salon->owner_id,
            "New application from {$application->name} for {$job->title}.",
            'application'
        );

        return redirect()->route('careers.show', $job)->with('success', 'Application sent. The salon will contact you if you are shortlisted.');
    }
}
