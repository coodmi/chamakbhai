<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\CampusAmbassadorApplication;
use Illuminate\Http\Request;

class CampusAmbassadorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of campus ambassador applications.
     */
    public function index()
    {
        $applications = CampusAmbassadorApplication::latest()->paginate(10);
        return view('backend.pages.campus-ambassador.index', compact('applications'));
    }

    /**
     * Display the specified application.
     */
    public function show(CampusAmbassadorApplication $application)
    {
        return view('backend.pages.campus-ambassador.show', compact('application'));
    }

    /**
     * Update the application status.
     */
    public function updateStatus(Request $request, CampusAmbassadorApplication $application)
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
    public function destroy(CampusAmbassadorApplication $application)
    {
        // Delete resume file if exists
        if ($application->resume) {
            \Storage::disk('public')->delete($application->resume);
        }

        $application->delete();

        return redirect()->route('admin.campus-ambassador.index')
            ->with('success', 'Application deleted successfully.');
    }
}
