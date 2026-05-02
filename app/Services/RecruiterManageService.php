<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\Recruiter;
use Illuminate\Support\Str;

class RecruiterManageService
{
    public function edit(Recruiter $recruiter)
    {
        return $recruiter;
    }

    public function update($request, $data)
    {
        $avatarName = $this->imageUpdate($request, 'avatar', $data);

        $updateResult = $data->update([
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'slug'          => Str::slug($request->first_name . ' ' . $request->last_name),
            'gender'        => $request->gender,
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

    protected function imageUpdate($request, $imageFieldName, $recruiter)
    {
            // if user image is provided
        if ($request->hasFile($imageFieldName)) {
                $oldImage = $recruiter->avatar;
                if ($oldImage && file_exists(public_path('images/profile/recruiter/' . $oldImage))) {
                        unlink(public_path('images/profile/recruiter/' . $oldImage));
                }
                $image = $request->file($imageFieldName);
                $imageName = time() . '.' . $image->extension();
                $image->move('images/profile/recruiter/', $imageName);
                $recruiter->avatar = url('images/profile/recruiter/'.$imageName);

                return $imageName;
            }

        return url('images/profile/recruiter/'.$recruiter->avatar);
    }
}
