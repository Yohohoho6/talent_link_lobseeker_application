<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobPost::with(['company', 'category'])
            ->where('is_active', true)
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount(['jobPost' => function ($query) {
            $query->where('is_active', true);
        }])
            ->orderBy('job_post_count', 'desc')
            ->get();

        $companies = Company::limit(6)->get();

        $slides = [
            [
                'image' => 'images/slides/Strategy.png',
                
            ],
            [
                'image' => 'images/slides/slide2.png',
                
            ],
            [
                'image' => 'images/slides/slide3.png',
                
            ],
            [
                'image' => 'images/slides/slide4.png',
                
            ],
            
            // Add more slides as needed
        ];

        return view('jobs.index', compact('jobs', 'categories', 'companies', 'slides'));
    }



    public function show(JobPost $jobPost)
    {
        $hasApplied = auth()->guard('web')->check() &&
            $jobPost->applications()
            ->where('user_id', auth()->id())
            ->exists();

        return view('jobs.show', [
            'job' => $jobPost->load('company', 'category'),
            'hasApplied' => $hasApplied
        ]);
    }

    public function showByCategory(Category $category)
    {
        $jobs = JobPost::with(['company', 'category'])
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->paginate(10);

        $categories = Category::withCount(['jobPost' => function ($query) {
            $query->where('is_active', true);
        }])
            ->orderBy('job_post_count', 'desc')
            ->get();

        return view('jobs.allJobs', [
            'jobs' => $jobs,
            'categories' => $categories,
            'selectedCategory' => $category
        ]);
    }

    public function allJobs(Request $request)
    {
        $query = JobPost::with(['company', 'category'])
            ->where('is_active', true);

        // Search by keyword (title or description)
        if ($request->has('keyword')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->keyword . '%')
                    ->orWhere('description', 'like', '%' . $request->keyword . '%')
                    ->orWhereHas('category', function ($q) use ($request) {
                        $q->where('name', 'like', '%' . $request->keyword . '%');
                    });
            });
        }

        // Filter by location
        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $jobs = $query->latest()->paginate(10);

        $categories = Category::withCount(['jobPost' => function ($query) {
            $query->where('is_active', true);
        }])
            ->orderBy('job_post_count', 'desc')
            ->get();

        return view('jobs.allJobs', [
            'jobs' => $jobs,
            'categories' => $categories,
            'selectedCategory' => null
        ]);
    }
}
