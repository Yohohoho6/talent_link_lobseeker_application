<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPost;
use App\Models\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:web');
    }

    public function index()
    {
        $applications = auth()->user()->applications()
            ->with(['jobPost.company', 'status'])
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function create(JobPost $jobPost)
    {

        if (auth()->user()->applications()->where('job_post_id', $jobPost->id)->exists()) {
            return redirect()->route('jobs.show', $jobPost)
                ->with('error', 'You have already applied for this position');
        }
        return view('applications.create', compact('jobPost'));
    }

    // Add this method to your ApplicationController
    public function destroy(Application $application)
    {
        // Verify the authenticated user owns this application
        if (auth()->id() !== $application->user_id) {
            abort(403, 'Unauthorized action.');
        }

        try {
            // Delete the CV file if exists
            if ($application->cv_form && Storage::exists('public/' . $application->cv_form)) {
                Storage::delete('public/' . $application->cv_form);
            }

            $application->delete();

            return redirect()->route('applications.index')
                ->with('success', 'Application deleted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete application: ' . $e->getMessage());
        }
    }
    public function store(Request $request, JobPost $jobPost)
    {
        $validated = $request->validate([
            'cv' => 'required|file|mimes:pdf|max:20480',
            'description' => 'required|string|min:20|max:2000',
        ]);

        try {
            $cvPath = $request->file('cv')->store('applications/cvs', 'public');

            $application = Application::create([
                'user_id' => auth()->id(),
                'job_post_id' => $jobPost->id,
                'cv_form' => $cvPath,
                'description' => $validated['description'],
                'status_id' => Application::STATUS_PENDING,
            ]);

            return redirect()->route('applications.show', $application)
                ->with('success', 'Application submitted successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to submit application: ' . $e->getMessage());
        }
    }

    public function show(Application $application)
    {
        // Authorize that the authenticated user owns this application or is the company
        if (auth()->guard('company')->check()) {
            if ($application->jobPost->company_id != auth()->guard('company')->id()) {
                abort(403);
            }
        } else {
            $this->authorize('view', $application);
        }

        // Load relationships for the view
        $application->load(['user', 'jobPost.company', 'status']);

        // Get all status options for company users
        $statuses = [];
        if (auth()->guard('company')->check()) {
            $statuses = ApplicationStatus::all();
        }

        return view('applications.show', [
            'application' => $application,
            'statuses' => $statuses
        ]);
    }

    public function updateStatus(Request $request, Application $application)
    {
        // Only allow company users who own the job post
        if (
            !auth()->guard('company')->check() ||
            $application->jobPost->company_id != auth()->guard('company')->id()
        ) {
            abort(403);
        }

        $request->validate([
            'status_id' => 'required|exists:application_statuses,id'
        ]);

        $application->update([
            'status_id' => $request->status_id
        ]);

        return back()->with('success', 'Application status updated successfully');
    }
}
