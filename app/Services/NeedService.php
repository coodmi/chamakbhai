<?php

namespace App\Services;

use App\Models\Need;
use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;

class NeedService implements CrudControllerInterface
{
    public function store($data)
    {
       $imageName = $this->imageStore($data, 'logo');

       //Store data
       $solution = Need::create([
            'title' => $data->title,
            'slug' => Str::slug($data->title),
            'short_description' => $data->short_description,
            'logo' => url('need/'.$imageName)
       ]);

       return $solution;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
       $imageName = $this->imageUpdate($request, 'logo', $data);
       $solutionUpdate = $data->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'short_description' => $request->short_description,
        ]);

        return $solutionUpdate;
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

    public function destroy($model)
    {
        $model->delete();
        return $model;
    }


    protected function imageStore($request, $imageFileName)
    {
        $image = $request->file($imageFileName);
        $imageName = time().'.'.$image->extension();
        $image->move('need/', $imageName);

        return $imageName;
    }

    protected function imageUpdate($request, $imageFieldName, $need)
    {
         // if user image is provided
         if ($request->hasFile($imageFieldName)) {
              $oldImage = $need->logo;
              if ($oldImage && file_exists(public_path('need/' . $oldImage))) {
                   unlink(public_path('need/' . $oldImage));
              }
              $image = $request->file($imageFieldName);
              $imageName = time() . '.' . $image->extension();
              $image->move('need/', $imageName);
              $need->logo = url('need/'.$imageName);

              return $imageName;
         }

         return url('need/'.$need->logo);
    }

}
