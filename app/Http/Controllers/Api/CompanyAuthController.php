<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CompanyAuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:companies',
            'password' => 'required|string|min:6|confirmed',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'website' => 'nullable|string',
            'description' => 'nullable|string',
            'address' => 'nullable|string',
        ]);

        $logoPath = null;
        if ($request -> hasFile('logo')) {
            $logoPath = $request -> file('logo') -> store('company_logos', 'public');
        }

        $company = Company::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'logo' => $logoPath,
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        $token = $company->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'company' => $company,
        ]);
    }

    public function login(Request $request)
    {
        // Custom guard: 'company'
        if (!Auth::guard('company')->attempt($request->only('email', 'password'))) {
            return response()->json([
                'message' => 'Invalid login detail'
            ], 401);
        }

        $company = Company::where('email', $request['email'])->firstOrFail();
        $token = $company->createToken('auth_token')->plainTextToken;

        return response()->json([
            'access_token' => $token,
            'token_type' => 'Bearer',
            'company' => $company,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Successfully logged out']);
    }
}
