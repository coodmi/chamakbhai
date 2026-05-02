<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\TestimonialStoreRequest;
use App\Http\Requests\TestimonialUpdateRequest;
use App\Models\Testimonial;
use App\Services\TestimonialService;
use Exception;
use Illuminate\Http\Request;


class TestimonialController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $testimonials = Testimonial::simplePaginate(10);
        return view('backend.pages.testimonial.index', compact('testimonials'));
    }

    public function create()
    {
        return view('backend.pages.testimonial.create');
    }

    public function store(TestimonialStoreRequest $request, TestimonialService $testimonialService)
    {
        try{
            $testimonialService->store($request);
            $this->setSuccessMessage('Testimonial has been created');
            return redirect()->route('admin.testimonial.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }
    public function edit(TestimonialService $testimonialService , Testimonial $testimonial)
    {
        $testimonial = $testimonialService->edit($testimonial);
        return view('backend.pages.testimonial.edit', compact('testimonial'));
    }

    public function update(TestimonialUpdateRequest $request, TestimonialService $testimonialService, Testimonial $testimonial)
    {
        try{
            $testimonialService->update($request, $testimonial);
            $this->setSuccessMessage('Testimonial has been updated');
            return redirect()->route('admin.testimonial.index');
        }catch(Exception $exception){
            $this->setErrorMessage($exception->getMessage());
            return redirect()->back();
        }
    }

    public function destroy(TestimonialService $testimonialService, Testimonial $testimonial)
    {
        $testimonial = $testimonialService->destroy($testimonial);
        $this->setSuccessMessage('Testimonial has been deleted');
        return redirect()->route('admin.testimonial.index');
    }
}
