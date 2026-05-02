<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\InstructorApplication;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of instructor applications.
     */
    public function index()
    {
        $applications = InstructorApplication::latest()->paginate(10);
        return view('backend.pages.instructor.index', compact('applications'));
    }

    /**
     * Display the specified application.
     */
    public function show(InstructorApplication $application)
    {
        return view('backend.pages.instructor.show', compact('application'));
    }

    /**
     * Update the application status.
     */
    public function updateStatus(Request $request, InstructorApplication $application)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'admin_notes' => 'nullable|string|max:1000'
        ]);

        $application->update([
            'status' => $request->status,
            'admin_notes' => $request->admin_notes
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully.');
    }

    /**
     * Remove the specified application.
     */
    public function destroy(InstructorApplication $application)
    {
        // Delete portfolio file if exists
        if ($application->portfolio) {
            \Storage::disk('public')->delete($application->portfolio);
        }

        $application->delete();

        return redirect()->route('admin.instructor.index')
            ->with('success', 'Application deleted successfully.');
    }
}
