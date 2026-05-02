<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\Student;
use Illuminate\Support\Str;

class StudentManageService
{
    public function edit(Student $student)
    {
        return $student;
    }

    public function update($request, $data)
    {
        $avatarName = $this->imageUpdate($request, 'avatar', $data);
        $updateResult = $data->update([
            'name'    => $request->name,
            'slug'          => Str::slug($request->name),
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

    protected function imageUpdate($request, $imageFieldName, $student)
    {
            // if user image is provided
        if ($request->hasFile($imageFieldName)) {
                $oldImage = $student->avatar;
                if ($oldImage && file_exists(public_path('images/profile/student/' . $oldImage))) {
                        unlink(public_path('images/profile/student/' . $oldImage));
                }
                $image = $request->file($imageFieldName);
                $imageName = time() . '.' . $image->extension();
                $image->move('images/profile/student/', $imageName);
                $student->avatar = url('images/profile/student/'.$imageName);

                return $imageName;
            }

        return url('images/profile/student/'.$student->avatar);
    }
}
