<?php

namespace App\Http\Controllers;

use App\Http\Requests\InstructorApplicationRequest;
use App\Models\InstructorApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstructorController extends Controller
{
    /**
     * Display the instructor application form.
     */
    public function create()
    {
        return view('frontend.instructor.application');
    }

    /**
     * Store a new instructor application.
     */
    public function store(InstructorApplicationRequest $request)
    {
        try {
            $data = $request->validated();

            // Handle portfolio upload
            if ($request->hasFile('portfolio')) {
                $portfolioPath = $request->file('portfolio')->store('instructor-portfolios', 'public');
                $data['portfolio'] = $portfolioPath;
            }

            InstructorApplication::create($data);

            return redirect()->back()->with('success', 'Your instructor application has been submitted successfully! We will review it and get back to you soon.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
}
