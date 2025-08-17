<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Application;
use App\Models\ApplicationStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyAuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.company.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('company')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('company.dashboard');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        return view('auth.company.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:companies',
            'password' => 'required|string|min:8|confirmed',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'website' => 'nullable|url',
            'address' => 'nullable|string',
            'description' => 'nullable|string'
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('company-logos', 'public');
        }

        $company = Company::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'logo' => $logoPath,
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
        ]);

        Auth::guard('company')->login($company);

        return redirect()->route('company.dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('company')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function dashboard()
    {
        $company = auth('company')->user();
        $jobPosts = $company->jobPosts()->withCount('applications')->latest()->get();

        $applications = Application::whereHas('jobPost', function ($query) use ($company) {
            $query->where('company_id', $company->id);
        })
            ->with(['user', 'jobPost', 'status'])
            ->latest()
            ->take(5)
            ->get();

        return view('company.dashboard', compact('jobPosts', 'applications'));
    }

    public function applications()
    {
        $applications = Application::whereIn(
            'job_post_id',
            auth('company')->user()->jobPosts->pluck('id')
        )
            ->with(['user', 'jobPost', 'status'])
            ->latest()
            ->paginate(10);

        return view('company.applications.index', compact('applications'));
    }

    public function showApplications(Application $application)
    {
        $this->authorize('view', $application);

        $statuses = ApplicationStatus::all();

        return view('applications.show', compact('application', 'statuses'));
    }


    public function updateStatus(Request $request, Application $application)
    {
        // Verify company owns the job post
        if (auth('company')->user()->id !== $application->jobPost->company_id) {
            abort(403);
        }

        $request->validate([
            'status_id' => 'required|exists:application_statuses,id'
        ]);

        $application->update(['status_id' => $request->status_id]);

        return redirect()->route('company.dashboard')
            ->with('success', 'Application status updated successfully!');
    }
}
