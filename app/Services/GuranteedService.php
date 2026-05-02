<?php

namespace App\Services;

use App\Models\Guranteed;

class GuranteedService
{
    public function storeOrUpdate($request)
    {
        $guranteed = Guranteed::updateOrCreate(
            [
                'id' => 1
            ],
            [
                'heading' => $request->heading,
                'title' => $request->title,
                'step_one' => $request->step_one,
                'step_two' => $request->step_two,
                'step_three' => $request->step_three,
            ]
        );

        return $guranteed;
    }
}
