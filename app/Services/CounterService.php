<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Models\Counter;
use App\Interfaces\CrudControllerInterface;

class CounterService implements CrudControllerInterface
{
    public function store($data)
    {
       //Store data
        $counter = Counter::create([
        'title' => $data->title,
        'slug' => Str::slug($data->title),
        'value' => preg_replace('/^(\d+)(\s?)/', '$1 ', $data->value), // Ensure a space after the numeric value
    ]);

        return $counter;
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $counterUpdate = $data->update([
            'title' => $request->title,
            'slug' => Str::slug($request->title),
            'value' => preg_replace('/^(\d+)(\s?)/', '$1 ', $request->value),
        ]);

        return $counterUpdate;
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
