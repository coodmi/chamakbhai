<?php

namespace App\Services;

use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;
use App\Models\Solution;
use Illuminate\Support\Str;

class SolutionService
{
    public function store($data)
    {
       $imageName = $this->imageStore($data, 'logo');

       //Store data
       $solution = Solution::create([
            'title' => $data->title,
            'slug' => Str::slug($data->title),
            'short_description' => $data->short_description,
            'logo' => url('solution/'.$imageName)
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
       $solutionUpadte = $data->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'short_description' => $request->short_description,
        ]);

        return $solutionUpadte;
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

    protected function imageStore($request, $imageFileName)
    {
        $image = $request->file($imageFileName);
        $imageName = time().'.'.$image->extension();
        $image->move('solution/', $imageName);

        return $imageName;
    }

    protected function imageUpdate($request, $imageFieldName, $solution)
     {
          // if user image is provided
          if ($request->hasFile($imageFieldName)) {
               $oldImage = $solution->logo;
               if ($oldImage && file_exists(public_path('solution/' . $oldImage))) {
                    unlink(public_path('solution/' . $oldImage));
               }
               $image = $request->file($imageFieldName);
               $imageName = time() . '.' . $image->extension();
               $image->move('solution/', $imageName);
               $solution->logo = url('solution/'.$imageName);

               return $imageName;
          }

          return url('solution/'.$solution->logo);
     }
}
