<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\LandingLead;
use App\Models\Course;
use App\Models\LandingPage;
use Illuminate\Http\Request;

class LandingLeadController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = LandingLead::with(['landingPage', 'course']);

        // Filter by course
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        // Filter by landing page
        if ($request->filled('landing_page_id')) {
            $query->where('landing_page_id', $request->landing_page_id);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filter by UTM source (lead source)
        if ($request->filled('utm_source')) {
            $query->where('utm_source', $request->utm_source);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('whatsapp_number', 'like', '%' . $search . '%');
            });
        }

        $leads = $query->latest()->paginate(20)->appends($request->query());

        // Get data for filter dropdowns
        $courses = Course::orderBy('title')->get(['id', 'title']);
        $landingPages = LandingPage::with('course')->orderBy('custom_title')->get();

        // Get unique UTM sources for filter
        $utmSources = LandingLead::whereNotNull('utm_source')
                                ->distinct()
                                ->pluck('utm_source')
                                ->filter()
                                ->sort()
                                ->values();

        return view('backend.pages.landing-leads.index', compact('leads', 'courses', 'landingPages', 'utmSources'));
    }

    public function exportCsv(Request $request)
    {
        $query = LandingLead::with(['landingPage', 'course']);

        // Apply the same filters as in index method
        if ($request->filled('course_id')) {
            $query->where('course_id', $request->course_id);
        }

        if ($request->filled('landing_page_id')) {
            $query->where('landing_page_id', $request->landing_page_id);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('utm_source')) {
            $query->where('utm_source', $request->utm_source);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('whatsapp_number', 'like', '%' . $search . '%');
            });
        }

        $leads = $query->latest()->get();

        $filename = 'landing_leads_export_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($leads) {
            $file = fopen('php://output', 'w');

            // Add CSV headers
            fputcsv($file, [
                'ID',
                'Created Date',
                'Course',
                'Landing Page',
                'Name',
                'Email',
                'WhatsApp Number',
                'UTM Source',
                'UTM Medium',
                'UTM Campaign',
                'UTM Term',
                'UTM Content'
            ]);

            // Add data rows
            foreach ($leads as $lead) {
                fputcsv($file, [
                    $lead->id,
                    $lead->created_at->format('Y-m-d H:i:s'),
                    $lead->course?->title ?? 'N/A',
                    $lead->landingPage?->display_title ?? 'N/A',
                    $lead->name,
                    $lead->email,
                    $lead->whatsapp_number ?? '',
                    $lead->utm_source ?? '',
                    $lead->utm_medium ?? '',
                    $lead->utm_campaign ?? '',
                    $lead->utm_term ?? '',
                    $lead->utm_content ?? ''
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function destroy(LandingLead $landing_lead)
    {
        $landing_lead->delete();
        $this->setSuccessMessage('Lead deleted.');
        return redirect()->route('admin.landing-leads.index');
    }
}

