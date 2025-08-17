<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Company;
use App\Models\ContactMessage;
use App\Models\JobPost;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{


    public function dashboard()
    {
        $stats = [
            'users' => User::where('role_id', 2)->count(),
            'companies' => Company::count(),
            'jobs' => JobPost::count(),
            'applications' => Application::count(),
            'contacts' => ContactMessage::count()
        ];

        $recentJobs = JobPost::with('company')
            ->latest()
            ->take(5)
            ->get();

        $recentUsers = User::where('role_id', 2)
            ->latest()
            ->take(5)
            ->get();

        $recentFeedbacks = ContactMessage::with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentJobs', 'recentUsers', 'recentFeedbacks'));
    }

    //admin user management
    public function usersIndex()
    {
        $users = User::where('role_id', 2)
            ->withCount('applications')
            ->latest()
            ->paginate(10);

        return view('admin.user_dashboard', compact('users'));
    }

    public function deleteUser(User $user)
    {
        Application::where('user_id', $user->id)->delete();

        $user->delete();

        return redirect()->route('admin.user_dashboard')
            ->with('success', 'User and their applications deleted successfully.');
    }

    // Add to your AdminController
    public function companiesIndex()
    {
        $companies = Company::withCount('JobPosts')
            ->latest()
            ->paginate(10);

        return view('admin.company_dashboard', compact('companies'));
    }

    public function verifyCompany(Company $company)
    {
        $company->update(['verified' => true]);

        return back()->with('success', 'Company verified successfully!');
    }

    public function unverifyCompany(Company $company)
    {
        $company->update(['verified' => false]);

        return back()->with('success', 'Company unverified successfully!');
    }


    // feedback management
    public function feedbacksIndex()
    {
        $feedbacks = ContactMessage::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.feedbacks_dashboard', compact('feedbacks'));
    }

    public function deleteFeedback(ContactMessage $feedback)
    {
        $feedback->delete();

        return back()->with('success', 'Feedback deleted successfully!');
    }
}
