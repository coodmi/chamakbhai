<?php

namespace App\Http\Controllers\Backend;

use App\Constants\Constants;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePartnerRequest;
use App\Models\Partner;
use App\Services\PartnerService;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $partners = Partner::simplePaginate(10);

        return view('backend.pages.partners.index', compact('partners'));
    }

    public function create(){
        return view('backend.pages.partners.create');
    }

    public function store(StorePartnerRequest $request, PartnerService $services){

        $data = $request->logo;
        $services->store($data, $request);

        $this->setSuccessMessage('Partner successfully Added.');
        return redirect()->route('admin.partner.index');
    }

    public function active(PartnerService $services, Partner $partner){
        $partner = $services->active($partner);
        $this->setSuccessMessage('Partner has been inactivated.');
        return redirect()->back();
    }

    public function inactive(PartnerService $services, Partner $partner){
        $partner = $services->inactive($partner);
        $this->setSuccessMessage('Partner has been activated.');
        return redirect()->back();
    }

    public function edit(Partner $partner){
        return view('backend.pages.partners.edit', compact('partner'));
    }

    public function update(StorePartnerRequest $request, PartnerService $services, Partner $partner){
        $data = $request->file('logo');
        $services->update($partner, $data);

        $this->setSuccessMessage('Partner has been updated');
        return redirect()->back();
    }

    public function destroy(Partner $partner){
        $partner->delete();

        $this->setSuccessMessage('Partner Deleted.');
        return redirect()->back();
    }
}
