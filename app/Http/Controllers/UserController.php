<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

use League\CommonMark\Extension\CommonMark\Node\Inline\Strong;

class UserController extends Controller
{
    public function edit()
    {
        $user = Auth::guard('web')->user();
        return view('user.profile.edit', compact('user'));
    }

    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile')->nullable()->after('email'); // Changed to string
        });
    }
    // public function index(){
    //     $companies = Company::limit(6)->get();
    // }


    public function update(Request $request)
    {
        $user = Auth::guard('web')->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:20480',
            'phone' => 'nullable|string|max:20',
        ]);

        try {
            DB::beginTransaction();

            // Handle profile removal
            if ($request->remove_profile == '1') {
                if ($user->profile && Storage::disk('public')->exists($user->profile)) {
                    Storage::disk('public')->delete($user->profile);
                }
                $validated['profile'] = null;
            }
            // Handle new upload
            elseif ($request->hasFile('profile')) {
                // Delete old file if exists
                if ($user->profile && Storage::disk('public')->exists($user->profile)) {
                    Storage::disk('public')->delete($user->profile);
                }

                // Store new file with proper path
                $path = $request->file('profile')->store('profiles', 'public');
                $validated['profile'] = str_replace('profiles/', '', $path); // Store relative path
            }

            $user->update($validated);
            DB::commit();

            return redirect()->route('user.dashboard')
                ->with('success', 'Profile updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Profile update error: ' . $e->getMessage());
            return back()->with('error', 'Profile update failed: ' . $e->getMessage());
        }
    }
}
