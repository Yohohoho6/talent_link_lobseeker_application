<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobPost;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:company');
    }

    public function index()
    {
        $jobPosts = auth('company')->user()->jobPosts
            ->withCount('applications')
            ->with('applications.status')
            ->latest()
            ->paginate(10);



        return view('company.job-posts.index', compact('jobPosts'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('job-posts.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['company_id'] = auth('company')->id();
        $validated['is_active'] = $request->has('is_active');

        JobPost::create($validated);

        return redirect()->route('company.dashboard')
            ->with('success', 'Job post created successfully');
    }

    public function show(JobPost $jobPost)
    {
        // Verify company owns the job post
        if (auth('company')->id() !== $jobPost->company_id) {
            abort(403);
        }

        return view('job-posts.show', [
            'jobPost' => $jobPost->load('applications.user', 'applications.status')
        ]);
    }

    public function edit(JobPost $jobPost)
    {
        // Verify company owns the job post
        if (auth('company')->id() !== $jobPost->company_id) {
            abort(403);
        }

        $categories = Category::all();
        return view('job-posts.edit', compact('jobPost', 'categories'));
    }

    public function update(Request $request, JobPost $jobPost)
    {
        if (auth('company')->id() !== $jobPost->company_id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_range' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->has('is_active');

        $jobPost->update($validated);

        return redirect()->route('job-posts.show', $jobPost)
            ->with('success', 'Job post update successfully');
    }




    public function destroy(JobPost $jobPost)
    {
        $this->authorize('delete', $jobPost);

        if ($jobPost->applications()->exists()) {
            return redirect()->back()->with('error', 'Cannot delete job post: it has applications.');
        }

        $jobPost->delete();

        return redirect()->route('company.dashboard')->with('success', 'Job post deleted successfully!');
    }
}
