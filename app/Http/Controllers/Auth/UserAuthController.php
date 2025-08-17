<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Models\Application;
use App\Models\ApplicationStatus;
use App\Models\Company;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class UserAuthController extends Controller
{

    public function showLoginForm()
    {
        $companies = Company::limit(6)->get();
        return view('auth.user.login', compact('companies'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            $user = Auth::user();
            $welcomeMessage = 'Welcome back, '.$user->name. '!';

            if ($user->isAdmin()){
                session()->flash('welcome_message', $welcomeMessage);
                return redirect()->intended(route('admin.dashboard'));
            }

            session()->flash('welcome_message', 'Welcome back.' . Auth::user()->name . '!');

            return redirect()->intended(route('jobs.index'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegisterForm()
    {
        $companies = Company::limit(6)->get();
        return view('auth.user.register', compact('companies'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string',
            'birth' => 'nullable|date',
        ]);

        $user = \App\Models\User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => bcrypt($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['date'] ?? null,
            'role_id' => 2 // Set Defauld to project role 
        ]);

        Auth::guard('web')->login($user);

        session()->flash('welcome_message', 'Welcome to TalentLink, ' . $user->name . '!');

        return redirect()->intended(route('jobs.index'));
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function dashboard()
    {
        $jobs = \App\Models\JobPost::with('company')
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        $applications = auth()->user()->applications()
            ->with(['jobPost.company', 'status'])
            ->latest()
            ->get();

        return view('user.dashboard', compact('jobs', 'applications'));
    }
}
