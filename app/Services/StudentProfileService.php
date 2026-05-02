<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentProfileService
{
    public function updateProfile($student, $request)
    {
        if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
            // Delete old avatar if it exists
            if ($student->avatar) {
                $oldAvatarPath = public_path('images/profile/student/' . basename($student->avatar));
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
        
            // Upload new avatar
            $image = $request->file('avatar');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move('images/profile/student', $imageName);
        
            // Set new avatar URL
            $avatarPath = url('images/profile/student/' . $imageName);
        } else {
            $avatarPath = $student->avatar; // Keep existing avatar if no new one is uploaded
        }
        $student->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'gender' => $request->gender,
            'phone' => $request->phone,
            'address' => $request->address,
            'qualification' => $request->qualification,
            'avatar' => $avatarPath,
        ]);

    }

    public function updatePassword($student, $data)
    {
        $currentPassword = $data['current_password'];
        $NewPassword = $data['password'];
        if(Hash::check($currentPassword, $student->password)){
            $student->password = Hash::make($NewPassword);
            $student->save();
        }else{
            throw ValidationException::withMessages([
                'current_password' => __("Doesn't matched with previous password."),
            ]);
        }

        return $student;
    }
}
