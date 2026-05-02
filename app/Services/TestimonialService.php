<?php

namespace App\Services;

use App\Interfaces\CrudControllerInterface;
use App\Models\Testimonial;
use Illuminate\Support\Str;

class TestimonialService implements CrudControllerInterface
{
    public function store($data)
    {
        $image = $this->imageStore($data, 'image');
        $testimonial = Testimonial::create([
            'name' => $data->name,
            'designation' => $data->designation,
            'content' => $data->content,
            'rating' => $data->rating,
            'image' => $image ? url('images/' . $image) : null,
        ]);

        return $testimonial;
    }

    public function edit($model)
    {
        return $model;
    }
    public function update($request, $testimonial)
    {
        $image = $this->imageUpdate($request, 'image', $testimonial);
        $testimonial->update([
            'name' => $request->name,
            'designation' => $request->designation,
            'content' => $request->content,
            'rating' => $request->rating,
            'image' => $image ? url('images/' . $image) : $testimonial->image,
        ]);

        return $testimonial;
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
               $oldImage = $data->image;
               if ($oldImage && file_exists(public_path('images/' . $oldImage))) {
                    unlink(public_path('images/' . $oldImage));
               }
               $image = $request->file($imageFieldName);
               $imageName = time() . '.' . $image->extension();
               $image->move('images/', $imageName);
               $data->image = url('images/'.$imageName);

               return $imageName;
          }

          return url('images/'.$data->image);
     }
}
