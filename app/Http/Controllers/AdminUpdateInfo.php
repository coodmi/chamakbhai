<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;


class AdminUpdateInfo extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function change()
    {
        return view('backend.pages.updatePassword');
    }

    public function update(Request $request)
    {
        $request->validate([
            'oldPassword' => 'required',
            'newPassword' => 'required|min:8|confirmed',
        ]);

        $user = User::find(auth()->user()->id);

        if (!Hash::check($request->oldPassword, $user->password)) {
            return redirect()->back()->withErrors(['oldPassword' => 'The current password does not match our records.']);
        }

        $user->password = Hash::make($request->newPassword);
        $user->save();

        return redirect()->back()->with('success', 'Password updated successfully.');
    }

    public function changeHeaderLogo()
    {
        return view('backend.pages.updateHeaderLogo');
    }
    // public function changeFooterLogo()
    // {
    //     return view('backend.pages.updateFooterLogo');
    // }

    public function updateHeaderLogo(Request $request)
    {
        $request->validate([
            'logo' => 'required|image|mimes:png,jpg,jpeg|max:2048', // Allow jpg/jpeg as well if needed
        ]);

        if ($request->hasFile('logo')) {
            $logo = $request->file('logo');

            // Define filename and destination path
            $filename = 'logo.png';
            $destinationPath = public_path('frontend/assets/images');

            // Check if the old logo exists and delete it
            $oldLogoPath = $destinationPath . '/' . $filename;
            if (File::exists($oldLogoPath)) {
                File::delete($oldLogoPath);
            }

            // Save the new logo
            $logo->move($destinationPath, $filename);

            // Update the admin's logo URL in the database
            $admin = auth()->user(); // Assuming the currently logged-in user is an admin
            $admin->logo = asset('frontend/assets/images/' . $filename);
            $admin->save();
        }

        return redirect()->back()->with('success', 'Logo updated successfully.');
    }
    // public function updateFooterLogo(Request $request)
    // {

    // }


}
