<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\GuranteedRequest;
use App\Models\Guranteed;
use App\Services\GuranteedService;
use Exception;
use Illuminate\Http\Request;

class GuranteedController extends Controller
{
    public function index()
    {
        $guranteed = Guranteed::first();
        return view('backend.pages.guranteed.add', compact('guranteed'));
    }

    public function update(GuranteedRequest $request, GuranteedService $guranteedService)
    {
        try{
            $guranteedService->storeOrUpdate($request);
            $this->setSuccessMessage('Guranteed has been updated');
            return redirect()->back();
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
        
    }
}
