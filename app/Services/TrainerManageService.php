<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\Support\Str;

class TrainerManageService
{

    public function edit(Trainer $trainer)
    {
        return $trainer;
    }

    public function store($request)
    {
        if ($request->hasFile('avatar')) {
            $image = $request->file('avatar');
            $imageName = time().'.'.$image->extension();  
            $image->move('images/profile/trainer/', $imageName);
            $imageUrl = url('images/profile/trainer/' . $imageName);
        }

        Trainer::create([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'slug'          => Str::slug($request->first_name . ' ' . $request->last_name),
            'gender'        => $request->gender,
            'trainer_type'        => $request->trainer_type,
            'email'         => $request->email,
            'password'      => bcrypt($request->password),
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'country'       => $request->country,
            'avatar'        => $imageUrl
        ]);
    }

    public function update($request, $data)
    {
        $avatarName = $this->imageUpdate($request, 'avatar', $data);

        $updateResult = $data->update([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'slug'          => Str::slug($request->first_name . ' ' . $request->last_name),
            'gender'        => $request->gender,
            'trainer_type'        => $request->trainer_type,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'address'       => $request->address,
            'qualification' => $request->qualification,
            'country'       => $request->country,
        ]);

        return $updateResult;
    }

    public function destroy($model)
    {
        $model->delete();
        return $model;
    }

    public function active($model)
    {
        $model->is_active = Constants::INACTIVE;
        $model->save();
        return $model;
    }

    public function inactive($model)
    {
        $model->is_active = Constants::ISACTIVE;
        $model->save();
        return $model;
    }
    
    public function verify($model)
    {
        $model->verified_at = Carbon::now();
        $model->save();
        return $model;
    }

    protected function imageUpdate($request, $imageFieldName, $trainer)
     {
          // if user image is provided
          if ($request->hasFile($imageFieldName)) {
               $oldImage = $trainer->avatar;
               if ($oldImage && file_exists(public_path('images/profile/trainer/' . $oldImage))) {
                    unlink(public_path('images/profile/trainer/' . $oldImage));
               }
               $image = $request->file($imageFieldName);
               $imageName = time() . '.' . $image->extension();
               $image->move('images/profile/trainer/', $imageName);
               $trainer->avatar = url('images/profile/trainer/'.$imageName);

               return $imageName;
          }

          return url('images/profile/trainer/'.$trainer->avatar);
     }
}
