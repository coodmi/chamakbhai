<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Services\HomepageContentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HomepageContentController extends Controller
{
    protected $homepageContentService;

    public function __construct(HomepageContentService $homepageContentService)
    {
        $this->homepageContentService = $homepageContentService;
    }

    /**
     * Display the homepage content management overview
     */
    public function index()
    {
        $sections = $this->homepageContentService->getAllSections();
        $statistics = $this->homepageContentService->getStatistics();
        
        return view('backend.homepage-content.index', compact('sections', 'statistics'));
    }

    /**
     * Show the form for editing a specific section
     */
    public function editSection($sectionName)
    {
        $section = $this->homepageContentService->getSection($sectionName);
        $features = $this->homepageContentService->getFeatures($sectionName);
        
        return view('backend.homepage-content.edit-section', compact('section', 'features', 'sectionName'));
    }

    /**
     * Update a homepage section
     */
    public function updateSection(Request $request, $sectionName)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:1000',
            'description' => 'nullable|string|max:2000',
            'content' => 'nullable|string',
            'settings' => 'nullable|string',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $data = $request->only(['title', 'subtitle', 'description', 'sort_order']);
            
            // Handle is_active checkbox - with hidden input, this will always be present
            // Hidden input sends '0', checkbox sends '1' when checked
            $data['is_active'] = (bool) $request->is_active;
            
            // Handle content JSON if present OR if this is the instructors section
            if (($request->has('content') && !empty($request->content)) || $sectionName === 'instructors') {
                if ($request->has('content') && is_string($request->content)) {
                    $decoded = json_decode($request->content, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['content'] = $decoded;
                    } else {
                        // For instructors section, initialize empty content if JSON is invalid
                        if ($sectionName === 'instructors') {
                            $data['content'] = ['featured_instructors' => []];
                        }
                    }
                } else if ($request->has('content')) {
                    $data['content'] = $request->content;
                } else if ($sectionName === 'instructors') {
                    // Initialize empty content for instructors section if no content provided
                    $data['content'] = ['featured_instructors' => []];
                }
            }
            
            // Handle settings JSON if present
            if ($request->has('settings') && !empty($request->settings)) {
                if (is_string($request->settings)) {
                    $decoded = json_decode($request->settings, true);
                    if (json_last_error() === JSON_ERROR_NONE) {
                        $data['settings'] = $decoded;
                    }
                } else {
                    $data['settings'] = $request->settings;
                }
            }

            $result = $this->homepageContentService->updateSection($sectionName, $data);
            
            if ($result) {
                return redirect()->route('admin.homepage-content.edit-section', $sectionName)
                    ->with('success', 'Section updated successfully');
            } else {
                return redirect()->back()
                    ->with('error', 'Failed to update section - no result returned')
                    ->withInput();
            }
        } catch (\Exception $e) {
            \Log::error('Homepage section update error: ' . $e->getMessage(), [
                'section_name' => $sectionName,
                'data' => $data ?? 'undefined',
                'trace' => $e->getTraceAsString()
            ]);
            return redirect()->back()
                ->with('error', 'Failed to update section: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display statistics management
     */
    public function statistics()
    {
        $statistics = $this->homepageContentService->getStatistics();
        
        return view('backend.homepage-content.statistics', compact('statistics'));
    }

    /**
     * Store or update a statistic
     */
    public function storeStatistic(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'number' => 'required|string|max:50',
            'label' => 'required|string|max:255',
            'description' => 'nullable|string|max:255',
            'icon' => 'nullable|string|max:100',
            'color' => 'nullable|string|max:50',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->only(['title', 'number', 'label', 'description', 'icon', 'color', 'sort_order']);
            
            // Handle is_active checkbox properly - default to true if not present
            $data['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;
            
            $statistic = $this->homepageContentService->updateStatistic($request->id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Statistic saved successfully',
                'statistic' => $statistic
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save statistic: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a statistic
     */
    public function deleteStatistic($id)
    {
        try {
            $this->homepageContentService->deleteStatistic($id);

            return response()->json([
                'success' => true,
                'message' => 'Statistic deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete statistic: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display features management for a section
     */
    public function features($sectionName)
    {
        $features = $this->homepageContentService->getFeatures($sectionName);
        
        return view('backend.homepage-content.features', compact('features', 'sectionName'));
    }

    /**
     * Store or update a feature
     */
    public function storeFeature(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'section_name' => 'required|string|max:100',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'icon' => 'nullable|string|max:100',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'sometimes|boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            $data = $request->only(['section_name', 'title', 'description', 'icon', 'sort_order']);
            
            // Handle is_active checkbox properly - default to true if not present
            $data['is_active'] = $request->has('is_active') ? (bool) $request->is_active : true;

            // Handle image upload
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/homepage'), $imageName);
                $data['image'] = 'uploads/homepage/' . $imageName;
            }

            $feature = $this->homepageContentService->updateFeature($request->id, $data);

            return response()->json([
                'success' => true,
                'message' => 'Feature saved successfully',
                'feature' => $feature
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to save feature: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a feature
     */
    public function deleteFeature($id)
    {
        try {
            $this->homepageContentService->deleteFeature($id);

            return response()->json([
                'success' => true,
                'message' => 'Feature deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete feature: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Initialize default homepage content
     */
    public function initializeDefaults()
    {
        try {
            $this->homepageContentService->initializeDefaults();

            return redirect()->route('admin.homepage-content.index')
                ->with('success', 'Default homepage content initialized successfully');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to initialize defaults: ' . $e->getMessage());
        }
    }

    /**
     * Clear all homepage content cache
     */
    public function clearCache()
    {
        try {
            $this->homepageContentService->clearAllCache();

            return response()->json([
                'success' => true,
                'message' => 'Homepage cache cleared successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to clear cache: ' . $e->getMessage()
            ], 500);
        }
    }
}