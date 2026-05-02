<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class JobSeekerProfileService
{
    public function updateProfile($jobseeker, $data)
    {
        if (isset($data['avatar']) && $data['avatar']->isValid()) {
            if ($jobseeker->avatar) {
                $oldAvatarPath = public_path('images/profile/jobseeker/'.basename($jobseeker->avatar));
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            $image = $data['avatar'];
            $imageName = time() . '.' . $image->extension();
            $image->move('images/profile/jobseeker', $imageName);
            $data['avatar'] = url('images/profile/jobseeker/' . $imageName);
        }
        if (isset($data['first_name']) && isset($data['last_name'])) {
            $data['slug'] = Str::slug($data['first_name'] . ' ' . $data['last_name']);
        }
        $jobseeker->fill($data);
        $jobseeker->save();

        return $jobseeker;
    }

    public function updatePassword($jobseeker, $data)
    {
        $currentPassword = $data['current_password'];
        $NewPassword = $data['password'];
        if(Hash::check($currentPassword, $jobseeker->password)){
            $jobseeker->password = Hash::make($NewPassword);
            $jobseeker->save();
        }else{
            throw ValidationException::withMessages([
                'current_password' => __("Doesn't matched with previous password."),
            ]);
        }

        return $jobseeker;
    }
}
