<?php

namespace App\Services;

use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class TrainerProfileService
{
    public function updateProfile($trainer, $data)
    {
        if (isset($data['avatar']) && $data['avatar']->isValid()) {
            if ($trainer->avatar) {
                $oldAvatarPath = public_path('images/profile/trainer/'.basename($trainer->avatar));
                if (file_exists($oldAvatarPath)) {
                    unlink($oldAvatarPath);
                }
            }
            $image = $data['avatar'];
            $imageName = time() . '.' . $image->extension();
            $image->move('images/profile/trainer', $imageName);
            $data['avatar'] = url('images/profile/trainer/' . $imageName);
        }
        if (isset($data['first_name']) && isset($data['last_name'])) {
            $data['slug'] = Str::slug($data['first_name'] . ' ' . $data['last_name']);
        }
        $trainer->fill($data);
        $trainer->save();

        return $trainer;
    }

    public function updatePassword($trainer, $data)
    {
        $currentPassword = $data['current_password'];
        $NewPassword = $data['password'];
        if(Hash::check($currentPassword, $trainer->password)){
            $trainer->password = Hash::make($NewPassword);
            $trainer->save();
        }else{
            throw ValidationException::withMessages([
                'current_password' => __("Doesn't matched with previous password."),
            ]);
        }

        return $trainer;
    }
}
