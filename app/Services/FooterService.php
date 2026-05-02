<?php

namespace App\Services;

use App\Interfaces\CrudControllerInterface;
use App\Models\FooterChild;
use App\Models\FooterSection;

class FooterService
{
    public function store(array $data)
    {
        
    }

    public function edit($model)
    {
        
    }

    public function update($request)
    {
        $footerPage = FooterSection::updateOrCreate(
            ['id'=> 1],
            [
                'footer_about' => $request->footer_about,
                'footer_content' => $request->footer_content,
                'facebook_url' => $request->facebook_url,
                'instagram_url' => $request->instagram_url,
                'twitter_url' => $request->twitter_url,
                'linkedin_url' => $request->linkedin_url,
                'about_us' => $request->about_us,
                'contact_us' => $request->contact_us,
                'case_studies' => $request->case_studies,
                'quote' => $request->quote,
                'terms_condition' => $request->terms_condition,
                'cookie_policy' => $request->cookie_policy,
                'privacy_policy' => $request->privacy_policy,
                'return_policy' => $request->return_policy,
            ]
        );

        return $footerPage;
    }

    public function destroy($model)
    {
        
    }

    public function active($model)
    {
        
    }

    public function inactive($model)
    {
        
    }
}
