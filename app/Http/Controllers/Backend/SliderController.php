<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSliderRequest;
use App\Http\Requests\UpdateSliderRequest;
use App\Models\Slider;
use App\Services\SliderService;

class SliderController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $sliders = Slider::simplePaginate(10);
        return view('backend.pages.slider.index', compact('sliders'));
    }

    public function create()
    {
        return view('backend.pages.slider.create');
    }

    public function store(StoreSliderRequest $request, SliderService $services)
    {
        $data = $request->only(['header', 'image', 'content']);
        $services->store($data, $request);
        $this->setSuccessMessage('Slider has been created');
        return redirect()->route('admin.slider.index');
    }

    public function edit(Slider $slider)
    {
        return view('backend.pages.slider.edit', compact('slider'));
    }

    public function update(UpdateSliderRequest $request, SliderService $services, Slider $slider)
    {
        $data = $request->only(['header', 'image', 'content']);
        $services->update($slider, $data);
        $this->setSuccessMessage('Slider has been updated');
        return redirect()->back();
    }

    public function destroy(SliderService $services, Slider $slider)
    {
        $services->destroy($slider);
        $this->setSuccessMessage('Slider has been deleted');
        return redirect()->back();
    }
}
