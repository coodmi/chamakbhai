<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\WhatYouGetRequest;
use App\Models\WhatYouGet;
use App\Services\WhatYouGetService;
use Exception;
use Illuminate\Http\Request;

class WhatWeGetController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $whatYouGets = WhatYouGet::take(3)->get();
        return view('backend.pages.whatweget.index', compact('whatYouGets'));
    }

    public function create()
    {
        return view('backend.pages.whatweget.create');
    }

    public function edit(WhatYouGetService $whatYouGetService, $id)
    {
        $data = WhatYouGet::findOrFail($id);
        $whatYouGet = $whatYouGetService->edit($data);
        return view('backend.pages.whatweget.edit', compact('whatYouGet'));
    }

    public function store(WhatYouGetRequest $request, WhatYouGetService $whatYouGetService)
    {
        try{
            $whatYouGetService->store($request);
            $this->setSuccessMessage('Data has been created');
            return redirect()->back();
        }catch(Exception $exception){
            return redirect()->back()->with('error', $exception->getMessage());
        }
    }

    public function update(WhatYouGetRequest $request, $id, WhatYouGetService $whatYouGetService)
    {
        try{
            $data = WhatYouGet::findOrFail($id);
            $whatYouGetService->update($request, $data);
            $this->setSuccessMessage('Data has been updated');
            return redirect()->back();
        }catch(Exception $exception){
            return redirect()->back()->with('error', $exception->getMessage());
        }
    }

    public function destroy(WhatYouGetService $whatYouGetService, $id)
    {
        $data = WhatYouGet::findOrFail($id);
        $whatYouGetService->destroy($data);
        $this->setSuccessMessage('Data has been deleted');
        return redirect()->back();
    }
}
