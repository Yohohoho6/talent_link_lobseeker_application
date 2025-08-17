<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'phone' => 'nullable|string',
            'birth' => 'nullable|date',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'date_of_birth' => $validated['birth'] ?? null,
            'role_id' => 2,
        ]);

        $token = $user -> createToken('auth_token') -> plainTextToken;

        return response() -> json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function login(Request $request) {
        if (!Auth::attempt($request -> only('email', 'password'))) {
            return response() -> json([
                'message' => 'Invalid login detail'
            ], 401);
        }

        $user = User::where('email', $request['email']) -> firstOrFail();
        $token = $user -> createToken('auth_token') -> plainTextToken;

        return response() -> json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function logout(Request $request) {
        $request -> user() -> currentAccessToken() -> delete();
        return response() -> json(['message' => 'Successfully logged out']);
    }

    public function dashboard()
    {
        $company = auth('company')->user();
        // $jobPosts = $company->jobPosts()->withCount('applications')->latest()->get();
        // $applications = $company->applications()->with(['user', 'jobPost', 'status'])->latest()->take(5)->get();

        return view('company.dashboard', compact('jobPosts', 'applications'));
    }

    
}
