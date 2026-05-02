<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Models\Trainer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Exception;

class ProfileController extends Controller
{
    public function index()
    {
        $trainer = Auth::guard('trainer')->user();
        
        // Get trainer's statistics
        $stats = [
            'courses_count' => $trainer->courseTrainers()->count(),
            'students_count' => $trainer->courseTrainers()
                ->with('course.studentCourses')
                ->get()
                ->sum(function($courseTrainer) {
                    return $courseTrainer->course->studentCourses->count();
                }),
            'lessons_count' => $trainer->lessons()->count(),
            'assignments_count' => $trainer->assignments()->count(),
        ];
        
        return view('frontend.userPanel.trainer.profile.index', compact('trainer', 'stats'));
    }
    
    public function edit()
    {
        $trainer = Auth::guard('trainer')->user();
        return view('frontend.userPanel.trainer.profile.edit', compact('trainer'));
    }
    
    public function update(Request $request)
    {
        $trainer = Auth::guard('trainer')->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:trainers,email,' . $trainer->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:1000',
            'expertise' => 'nullable|string|max:500',
            'experience_years' => 'nullable|integer|min:0|max:50',
            'linkedin_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'website_url' => 'nullable|url|max:255',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        try {
            // Split name into first_name and last_name
            $nameParts = explode(' ', $request->name, 2);
            $firstName = $nameParts[0] ?? '';
            $lastName = $nameParts[1] ?? '';

            $updateData = [
                'name' => $request->name,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $request->email,
                'phone' => $request->phone,
                'bio' => $request->bio,
                'expertise' => $request->expertise,
                'experience_years' => $request->experience_years,
                'linkedin_url' => $request->linkedin_url,
                'twitter_url' => $request->twitter_url,
                'website_url' => $request->website_url,
            ];
            
            // Handle profile image upload
            if ($request->hasFile('profile_image')) {
                // Delete old image if exists and it's stored in storage/public
                if ($trainer->avatar && str_contains($trainer->avatar, 'storage/')) {
                    $oldImagePath = str_replace('storage/', '', parse_url($trainer->avatar, PHP_URL_PATH));
                    if (Storage::disk('public')->exists($oldImagePath)) {
                        Storage::disk('public')->delete($oldImagePath);
                    }
                }

                $image = $request->file('profile_image');
                $imageName = 'trainer_' . $trainer->id . '_' . time() . '.' . $image->extension();
                $imagePath = $image->storeAs('trainers/profiles', $imageName, 'public');

                $updateData['avatar'] = asset('storage/' . $imagePath);
            }
            
            $trainer->update($updateData);
            
            return redirect()->route('trainer.profile.index')
                ->with('success', 'Profile updated successfully.');
                
        } catch (Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating profile: ' . $e->getMessage())
                ->withInput();
        }
    }
}
