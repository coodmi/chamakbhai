<?php

namespace App\Http\Controllers;

use App\Http\Requests\CampusAmbassadorApplicationRequest;
use App\Models\CampusAmbassadorApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CampusAmbassadorController extends Controller
{
    /**
     * Display the campus ambassador application form.
     */
    public function create()
    {
        return view('frontend.campus-ambassador.application');
    }

    /**
     * Store a new campus ambassador application.
     */
    public function store(CampusAmbassadorApplicationRequest $request)
    {
        try {
            $data = $request->validated();

            // Handle social media links
            $socialMediaLinks = [];
            if ($request->facebook) $socialMediaLinks['facebook'] = $request->facebook;
            if ($request->instagram) $socialMediaLinks['instagram'] = $request->instagram;
            if ($request->linkedin) $socialMediaLinks['linkedin'] = $request->linkedin;
            if ($request->twitter) $socialMediaLinks['twitter'] = $request->twitter;

            $data['social_media_links'] = $socialMediaLinks;

            // Handle resume upload
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('campus-ambassador-resumes', 'public');
                $data['resume'] = $resumePath;
            }

            // Remove individual social media fields from data array
            unset($data['facebook'], $data['instagram'], $data['linkedin'], $data['twitter']);

            CampusAmbassadorApplication::create($data);

            return redirect()->back()->with('success', 'Your application has been submitted successfully! We will review it and get back to you soon.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.')->withInput();
        }
    }
}
