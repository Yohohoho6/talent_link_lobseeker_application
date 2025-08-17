<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\JobPost;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function categorySearch($categoryId)
    {
        // Fix 1: Correct method name from findOrFall to findOrFail
        $category = Category::findOrFail($categoryId);

        // Fix 2: Use consistent relationship name (jobPost instead of activeJobPosts)
        $jobs = JobPost::with(['company', 'category'])
            ->where('category_id', $category->id)
            ->where('is_active', true)
            ->latest()
            ->paginate(10);

        // Fix 3: Consistent relationship naming
        $categories = Category::withCount(['jobPost' => function($query) {
                $query->where('is_active', true);
            }])
            ->orderBy('job_post_count', 'desc')
            ->get();

        return view('jobs.allJobs', [  // Changed to allJobs view
            'jobs' => $jobs,
            'categories' => $categories,
            'selectedCategory' => $category
        ]);
    }

    // You can remove the showByCategory method as it's redundant now
    // The categorySearch method handles this functionality
}