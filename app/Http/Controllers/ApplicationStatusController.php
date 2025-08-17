<?php

namespace App\Http\Controllers;

use App\Models\ApplicationStatus;
use Illuminate\Http\Request;

class ApplicationStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $statuses = ApplicationStatus::all();
        return view('application-statuses.index', compact('statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('application-statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:application_statuses',
            'description' => 'nullable|string',
        ]);

        ApplicationStatus::create($validated);

        return redirect()->route('application-statuses.index')
            ->with('success', 'Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ApplicationStatus $applicationStatus)
    {
        return view('application-statuses.show', compact('applicationStatus'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ApplicationStatus $applicationStatus)
    {
        return view('application-statuses.edit', compact('applicationStatus'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ApplicationStatus $applicationStatus)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:application_statuses,name,'.$applicationStatus->id,
            'description' => 'nullable|string',
        ]);

        $applicationStatus->update($validated);

        return redirect()->route('application-statuses.index')
            ->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ApplicationStatus $applicationStatus)
    {
        $applicationStatus->delete();

        return redirect()->route('application-statuses.index')
            ->with('success', 'Status deleted successfully.');
    }
}