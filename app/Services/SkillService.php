<?php

namespace App\Services;

use App\Models\Skill;
use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Interfaces\CrudControllerInterface;

class SkillService implements CrudControllerInterface
{
    public function store($data)
    {
       //Store data
        $skill = Skill::create([
            'name' => $data->name,
            'slug' => Str::slug($data->name),
        ]);

        return $skill;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $skillUpdate = $data->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
        ]);

        return $skillUpdate;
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
