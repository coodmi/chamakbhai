<?php

namespace App\Services;

use App\Models\Slider;

class SliderService
{
    public function store(array $data, $request)
    {
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'.'.$image->extension();  
            $image->move('images/slider/', $imageName);
            $imageUrl = url('images/slider/' . $imageName);
        }

        Slider::create([
            // 'header' => $request->header,
            'image' => $imageUrl,
            // 'content' => $request->content
        ]);

        return $data;
    }

    public function edit($model)
    {

    }

    public function update($model, $data)
    {
        if(isset($data['image']) && $data['image']->isValid()){
            if ($model->image && file_exists(public_path('images/slider/'.$model->image))) {
                unlink(public_path('images/slider/'.$model->image));
            }
            $image = $data['image'];
            $imageName = time().'.'.$image->extension();  
            $image->move('images/slider/', $imageName);
            $imageUrl = url('images/slider/' . $imageName);
            $data['image'] = $imageUrl;
        }

        $model->fill($data);
        $model->save();
    }

    public function destroy($model)
    {
        return $model->delete();
    }

    public function active($model)
    {
        
    }

    public function inactive($model)
    {
        
    }
}
