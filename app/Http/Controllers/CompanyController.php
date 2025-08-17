<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class CompanyController extends Controller
{

    public function index()
    {
        $companies = Company::withCount('JobPosts')
            ->orderBy('name')
            ->paginate(12);

        return view('company.all_companies', compact('companies'));
    }

    public function edit()
    {
        $company = Auth::guard('company')->user();
        return view('company.profile.edit', compact('company'));
    }

    public function show(Company $company)
    {
        $company->load('JobPosts');
        return view('company.show', compact('company'));
    }

    public function update(Request $request)
    {
        $company = Auth::guard('company')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email,' . $company->id,
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:20480',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg|max:20480',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'address' => 'nullable|string',
        ]);

        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($company->logo) {
                Storage::delete('public/' . $company->logo);
            }

            $path = $request->file('logo')->store('company/logos', 'public');
            $validated['logo'] = $path;
        }

        if ($request->hasFile('background_image')) {
            if ($company->background_image) {
                Storage::delete('public/' . $company->background_image);
            }

            $path = $request->file('background_image')->store('company/background', 'public');
            $validated['background_image'] = $path;
        }

        if ($request->has('remove_background_image')) {
            if ($company->background_image) {
                Storage::delete('public/' . $company->background_image);
                $validated['background_image'] = null;
            }
        }

        $company->update($validated);

        return redirect()->route('company.dashboard')
            ->with('success', 'Profile updated successfully!');
    }
}