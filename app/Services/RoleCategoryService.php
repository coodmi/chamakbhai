<?php

namespace App\Services;

use App\Models\Job\RoleCategory;
use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;

class RoleCategoryService implements CrudControllerInterface
{
    public function store($data)
    {
       //Store data
        $role = RoleCategory::create([
            'title' => $data->title,
            'slug' => Str::slug($data->title),
    ]);

        return $role;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $roleUpdate = $data->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
        ]);

        return $roleUpdate;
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
