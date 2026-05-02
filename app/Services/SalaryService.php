<?php

namespace App\Services;

use Illuminate\Support\Str;
use App\Constants\Constants;
use App\Models\Salary;
use App\Interfaces\CrudControllerInterface;

class SalaryService implements CrudControllerInterface
{
    public function store($data)
    {
        $salaryRange = "{$data['from']} - {$data['to']} {$data['frequency']}";
        $counter = Salary::create([
            'salary_range' => $salaryRange,
        ]);
    }

    public function edit($model)
    {
        return $model;
    }

    public function update($request, $data)
    {
        $salaryRange = "{$request['from']} - {$request['to']} {$request['frequency']}";

        $salaryUpdate = $data->update([
            'salary_range' => $salaryRange,
        ]);

        return $salaryUpdate;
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
