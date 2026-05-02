<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;

class PopupController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Popup::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('form_title', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Filter by trigger type
        if ($request->filled('trigger_type')) {
            $query->where('trigger_type', $request->trigger_type);
        }

        // Order by latest first
        $popups = $query->orderBy('created_at', 'desc')
                       ->paginate(10)
                       ->appends(request()->query());

        return view('backend.pages.popups.index', compact('popups'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $landingPages = \App\Models\LandingPage::orderBy('custom_title')->get(['id', 'custom_title', 'slug', 'course_id']);
        return view('backend.pages.popups.create', compact('landingPages'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_active' => 'nullable|in:on,1,true',
            'trigger_type' => 'required|in:time,scroll,both',
            'trigger_time' => 'required|integer|min:1|max:300',
            'trigger_scroll' => 'required|integer|min:1|max:100',
            'display_frequency' => 'required|in:always,once_per_session,once_per_user',
            'display_duration' => 'nullable|integer|min:1|max:60',
            'show_close_button' => 'nullable|in:on,1,true',
            'overlay_clickable' => 'nullable|in:on,1,true',
            'popup_size' => 'required|in:small,medium,large',
            'popup_position' => 'required|in:center,top,bottom',
            'background_color' => 'required|string|max:7',
            'text_color' => 'required|string|max:7',
            'button_color' => 'required|string|max:7',
            'include_lead_form' => 'nullable|in:on,1,true',
            'form_title' => 'nullable|string|max:255',
            'form_subtitle' => 'nullable|string|max:500',
            'button_text' => 'required|string|max:50',
            'success_message' => 'required|string|max:500',
            'show_on_all_pages' => 'nullable|in:on,1,true',
            'target_pages' => 'nullable|array',
            'exclude_pages' => 'nullable|array',
            'target_landing_pages' => 'nullable|array',
            'use_custom_thank_you_page' => 'nullable|in:on,1,true',
            'thank_you_page_title' => 'nullable|string|max:255',
            'thank_you_page_subtitle' => 'nullable|string|max:500',
            'thank_you_page_content' => 'nullable|string',
            'thank_you_page_button_text' => 'nullable|string|max:100',
            'thank_you_page_button_url' => 'nullable|url|max:500',
            'thank_you_page_background_color' => 'nullable|string|max:7',
            'thank_you_page_text_color' => 'nullable|string|max:7',
            'thank_you_page_button_color' => 'nullable|string|max:7'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        
        // Handle boolean fields
        $data['is_active'] = $request->has('is_active');
        $data['show_close_button'] = $request->has('show_close_button');
        $data['overlay_clickable'] = $request->has('overlay_clickable');
        $data['include_lead_form'] = $request->has('include_lead_form');
        $data['show_on_all_pages'] = $request->has('show_on_all_pages');
        $data['use_custom_thank_you_page'] = $request->has('use_custom_thank_you_page');

        // Handle array fields
        $data['target_pages'] = $request->has('target_pages') ? array_filter($request->target_pages) : null;
        $data['exclude_pages'] = $request->has('exclude_pages') ? array_filter($request->exclude_pages) : null;
        $data['target_landing_pages'] = $request->has('target_landing_pages') ? array_filter($request->target_landing_pages) : null;

        $popup = Popup::create($data);

        Session::flash('success', 'Popup created successfully!');
        return redirect()->route('admin.popups.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Popup $popup)
    {
        return view('backend.pages.popups.show', compact('popup'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Popup $popup)
    {
        $landingPages = \App\Models\LandingPage::orderBy('custom_title')->get(['id', 'custom_title', 'slug', 'course_id']);
        return view('backend.pages.popups.edit', compact('popup', 'landingPages'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Popup $popup)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'is_active' => 'nullable|in:on,1,true',
            'trigger_type' => 'required|in:time,scroll,both',
            'trigger_time' => 'required|integer|min:1|max:300',
            'trigger_scroll' => 'required|integer|min:1|max:100',
            'display_frequency' => 'required|in:always,once_per_session,once_per_user',
            'display_duration' => 'nullable|integer|min:1|max:60',
            'show_close_button' => 'nullable|in:on,1,true',
            'overlay_clickable' => 'nullable|in:on,1,true',
            'popup_size' => 'required|in:small,medium,large',
            'popup_position' => 'required|in:center,top,bottom',
            'background_color' => 'required|string|max:7',
            'text_color' => 'required|string|max:7',
            'button_color' => 'required|string|max:7',
            'include_lead_form' => 'nullable|in:on,1,true',
            'form_title' => 'nullable|string|max:255',
            'form_subtitle' => 'nullable|string|max:500',
            'button_text' => 'required|string|max:50',
            'success_message' => 'required|string|max:500',
            'show_on_all_pages' => 'nullable|in:on,1,true',
            'target_pages' => 'nullable|array',
            'exclude_pages' => 'nullable|array',
            'target_landing_pages' => 'nullable|array',
            'use_custom_thank_you_page' => 'nullable|in:on,1,true',
            'thank_you_page_title' => 'nullable|string|max:255',
            'thank_you_page_subtitle' => 'nullable|string|max:500',
            'thank_you_page_content' => 'nullable|string',
            'thank_you_page_button_text' => 'nullable|string|max:100',
            'thank_you_page_button_url' => 'nullable|url|max:500',
            'thank_you_page_background_color' => 'nullable|string|max:7',
            'thank_you_page_text_color' => 'nullable|string|max:7',
            'thank_you_page_button_color' => 'nullable|string|max:7'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                           ->withErrors($validator)
                           ->withInput();
        }

        $data = $request->all();
        
        // Handle boolean fields
        $data['is_active'] = $request->has('is_active');
        $data['show_close_button'] = $request->has('show_close_button');
        $data['overlay_clickable'] = $request->has('overlay_clickable');
        $data['include_lead_form'] = $request->has('include_lead_form');
        $data['show_on_all_pages'] = $request->has('show_on_all_pages');
        $data['use_custom_thank_you_page'] = $request->has('use_custom_thank_you_page');

        // Handle array fields  
        $data['target_pages'] = $request->has('target_pages') ? array_filter($request->target_pages) : null;
        $data['exclude_pages'] = $request->has('exclude_pages') ? array_filter($request->exclude_pages) : null;
        $data['target_landing_pages'] = $request->has('target_landing_pages') ? array_filter($request->target_landing_pages) : null;

        $popup->update($data);

        Session::flash('success', 'Popup updated successfully!');
        return redirect()->route('admin.popups.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Popup $popup)
    {
        $popup->delete();
        
        Session::flash('success', 'Popup deleted successfully!');
        return redirect()->route('admin.popups.index');
    }

    /**
     * Toggle popup status
     */
    public function toggle(Popup $popup)
    {
        $popup->update([
            'is_active' => !$popup->is_active
        ]);

        $status = $popup->is_active ? 'activated' : 'deactivated';
        Session::flash('success', "Popup {$status} successfully!");
        
        return redirect()->back();
    }

    /**
     * Get popup analytics
     */
    public function analytics()
    {
        $popups = Popup::select('id', 'title', 'views_count', 'submissions_count', 'created_at')
                      ->orderBy('views_count', 'desc')
                      ->get();

        $totalViews = $popups->sum('views_count');
        $totalSubmissions = $popups->sum('submissions_count');
        $conversionRate = $totalViews > 0 ? round(($totalSubmissions / $totalViews) * 100, 2) : 0;

        return view('backend.pages.popups.analytics', compact('popups', 'totalViews', 'totalSubmissions', 'conversionRate'));
    }
}
