<?php

namespace App\Services;

use App\Constants\Constants;
use App\Models\Partner;
use Illuminate\Support\Str;

class PartnerService
{
    public function store(array $data, $request)
    {
        if ($request->hasFile('logo')) {
            foreach ($request->file('logo') as $file) {
                $randomString = Str::random(10);
                $imageName = $randomString . '.' . $file->extension();
                $file->move('images/partner', $imageName);
                
                Partner::create([
                    'logo' => url('images/partner/' . $imageName),
                ]);
            }
        }

        return $data;
    }

    public function edit($model)
    {

    }

    public function update($model, $data)
    {
        if ($data && $data->isValid()) {
            $filePath = 'images/partner/';
            $imageName = time() . '.' . $data->extension();
            
            if ($model->logo && file_exists($filePath . public_path($model->logo))) {
                unlink($filePath . public_path($model->logo));
            }
            $data->move($filePath, $imageName);
            
            $model->logo = url('images/partner/' . $imageName);
        }
        $model->save();
    }

    public function destroy($model)
    {
        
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
}
