<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\FooterChild;
use App\Models\FooterSection;
use App\Models\PrivacyPolicy;
use App\Models\RefundPolicy;
use App\Models\TermsOfCondition;
use App\Services\FooterService;
use Illuminate\Http\Request;

class FooterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index(){
        $section = FooterSection::first();
        return view('backend.pages.footer.index', compact('section'));
    }

    public function update(Request $request, FooterService $footerService)
    {
        $footerService->update($request);

        $this->setSuccessMessage('Footer settings updated successfully.');
        return redirect()->back();
    }


    public function privacyPolicy()
    {
        $privacyPolicy = PrivacyPolicy::first();
        return view('backend.pages.privacy-police.create', compact('privacyPolicy'));
    }

    public function termsConditions()
    {
        $termsConditions = TermsOfCondition::first();
        return view('backend.pages.terms-condition.create', compact('termsConditions'));
    }

    public function refundPolicy()
    {
        $refundPolicy = RefundPolicy::first();
        return view('backend.pages.refund-policy.create', compact('refundPolicy'));
    }

    public function aboutUs()
    {
        $aboutus = About::first();
        return view('backend.pages.about-us.create', compact('aboutus'));
    }

    public function aboutUsUpdate(Request $request)
    {
        About::updateOrCreate([
            'id' => 1
        ], [
            'content' => $request->content
        ]);
        $this->setSuccessMessage('About has been updated successfully.');
        return redirect()->back();
    }

    public function privacyPolicyUpdate(Request $request)
    {
        PrivacyPolicy::updateOrCreate([
            'id' => 1
        ], [
            'content' => $request->content
        ]);
        $this->setSuccessMessage('Privacy & Policy has been updated successfully.');
        return redirect()->back();
    }

    public function termsConditionsUpdate(Request $request)
    {
        TermsOfCondition::updateOrCreate([
            'id' => 1
        ], [
            'content' => $request->content
        ]);
        $this->setSuccessMessage('Terms and Conditions has been updated successfully.');
        return redirect()->back();
    }

    public function refundPolicyUpdate(Request $request)
    {
        RefundPolicy::updateOrCreate([
            'id' => 1
        ], [
            'content' => $request->content
        ]);
        $this->setSuccessMessage('Refund & Policy has been updated successfully.');
        return redirect()->back();
    }


}
