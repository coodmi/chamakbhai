<?php

namespace App\Services;

use App\Models\Job\CompanyType;
use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;

class CompanyTypeService implements CrudControllerInterface
{
    public function store($data)
    {
       //Store data
        $companyType = CompanyType::create([
            'title' => $data->title,
            'slug' => Str::slug($data->title),
    ]);

        return $companyType;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $companyTypeUpdate = $data->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
        ]);

        return $companyTypeUpdate;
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
}