<?php

namespace App\Services;

use App\Interfaces\CrudControllerInterface;
use App\Models\WhatYouGet;
use Illuminate\Support\Str;

class WhatYouGetService implements CrudControllerInterface
{
    public function store($data)
    {
        $image = $this->imageStore($data, 'logo');
        $whatyouget = WhatYouGet::create([
            'title' => $data->title,
            'short_description' => $data->short_description,
            'slug' => Str::slug($data->title),
            'logo' => url('images/'.$image)
        ]);

        return $whatyouget;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        // Initialize the data to be updated
        $updateData = [
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'short_description' => $request->short_description,
        ];

        // Handle image upload/update only if a new image is uploaded
        if ($request->hasFile('logo')) {
            $image = $this->imageUpdate($request, 'logo', $data);
            $updateData['logo'] = url('images/' . $image);
        }

        // Update the model with the prepared data
        $whatYouGet = $data->update($updateData);

        return $whatYouGet;
    }

    public function destroy($model)
    {
        $model->delete();
        return $model;
    }

    public function active($model)
    {
        //
    }

    public function inactive($model)
    {
        //
    }


    protected function imageStore($request, $imageFileName)
    {
        $image = $request->file($imageFileName);
        $imageName = time().'.'.$image->extension();
        $image->move('images/', $imageName);

        return $imageName;
    }

    protected function imageUpdate($request, $imageFieldName, $data)
     {
          // if user image is provided
          if ($request->hasFile($imageFieldName)) {
               $oldImage = $data->logo;
               if ($oldImage && file_exists(public_path('images/' . $oldImage))) {
                    unlink(public_path('images/' . $oldImage));
               }
               $image = $request->file($imageFieldName);
               $imageName = time() . '.' . $image->extension();
               $image->move('images/', $imageName);
               $data->logo = url('images/'.$imageName);

               return $imageName;
          }
          
          return url('images/'.$data->logo);
     }
}
