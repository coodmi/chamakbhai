<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class RecruiterProfileService
{
    public function updateProfile($recruiter, $data)
    {
        if (isset($data['avatar']) && $data['avatar']->isValid()) {
            if ($recruiter->avatar) {
                $oldAvatarPath = public_path('images/profile/recruiter/'.basename($recruiter->avatar));
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            $image = $data['avatar'];
            $imageName = time() . '.' . $image->extension();
            $image->move('images/profile/recruiter', $imageName);
            $data['avatar'] = url('images/profile/recruiter/' . $imageName);
        }
        if (isset($data['first_name']) && isset($data['last_name'])) {
            $data['slug'] = Str::slug($data['first_name'] . ' ' . $data['last_name']);
        }
        $recruiter->fill($data);
        $recruiter->save();

        return $recruiter;
    }

    public function updatePassword($recruiter, $data)
    {
        $currentPassword = $data['current_password'];
        $NewPassword = $data['password'];
        if(Hash::check($currentPassword, $recruiter->password)){
            $recruiter->password = Hash::make($NewPassword);
            $recruiter->save();
        }else{
            throw ValidationException::withMessages([
                'current_password' => __("Doesn't matched with previous password."),
            ]);
        }

        return $recruiter;
    }
}
