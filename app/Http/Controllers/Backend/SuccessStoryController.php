<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SuccessStoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $successStories = SuccessStory::with('course')
            ->orderBy('display_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('backend.pages.success-stories.index', compact('successStories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $courses = Course::where('is_active', 1)->orderBy('title')->get();
        $categories = SuccessStory::getCategories();
        $contentTypes = SuccessStory::getContentTypes();
        $videoPlatforms = SuccessStory::getVideoPlatforms();

        return view('backend.pages.success-stories.create', compact(
            'courses',
            'categories',
            'contentTypes',
            'videoPlatforms'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'nullable|email|max:255',
            'testimonial_content' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
            'content_type' => 'required|in:text,video,mixed',
            'category' => 'required|in:career_change,skill_upgrade,promotion,freelancing,entrepreneurship,other',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
            'video_platform' => 'nullable|in:youtube,vimeo',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'course_id' => 'nullable|exists:courses,id',
            'completion_date' => 'nullable|date',
            'salary_increase_percentage' => 'nullable|numeric|min:0|max:999.99',
            'career_change_months' => 'nullable|integer|min:0',
            'display_order' => 'nullable|integer|min:0',
        ]);

        $data = $request->all();

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $this->uploadFile($request->file('profile_photo'), 'success-stories/profiles');
        }

        // Handle multiple images upload
        if ($request->hasFile('images')) {
            $imageUrls = [];
            $imageMetadata = [];
            
            foreach ($request->file('images') as $index => $image) {
                $imageUrl = $this->uploadFile($image, 'success-stories/gallery');
                $imageUrls[] = $imageUrl;
                
                // Store metadata if provided
                $imageMetadata[] = [
                    'title' => '',
                    'alt_text' => '',
                    'order' => $index
                ];
            }
            
            $data['images'] = $imageUrls;
            $data['image_metadata'] = $imageMetadata;
            $data['images_count'] = count($imageUrls);
        }

        // Handle skills and achievements as arrays
        if ($request->filled('skills_gained')) {
            $data['skills_gained'] = array_filter(explode(',', $request->skills_gained));
        }

        if ($request->filled('achievements')) {
            $data['achievements'] = array_filter(explode(',', $request->achievements));
        }

        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['student_name'] . '-' . Str::random(6));
        }

        SuccessStory::create($data);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuccessStory $successStory)
    {
        $successStory->load('course');
        return view('backend.pages.success-stories.show', compact('successStory'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuccessStory $successStory)
    {
        $courses = Course::where('is_active', 1)->orderBy('title')->get();
        $categories = SuccessStory::getCategories();
        $contentTypes = SuccessStory::getContentTypes();
        $videoPlatforms = SuccessStory::getVideoPlatforms();

        return view('backend.pages.success-stories.edit', compact(
            'successStory',
            'courses',
            'categories',
            'contentTypes',
            'videoPlatforms'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuccessStory $successStory)
    {
        // Add debugging
        \Log::info('Success Story Update Request', [
            'request_data' => $request->except(['profile_photo', 'new_images']),
            'has_profile_photo' => $request->hasFile('profile_photo'),
            'has_new_images' => $request->hasFile('new_images'),
            'story_id' => $successStory->id
        ]);

        $request->validate([
            'student_name' => 'required|string|max:255',
            'student_email' => 'nullable|email|max:255',
            'testimonial_content' => 'required|string',
            'rating' => 'required|numeric|min:1|max:5',
            'content_type' => 'required|in:text,video,mixed',
            'category' => 'required|in:career_change,skill_upgrade,promotion,freelancing,entrepreneurship,other',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'video_url' => 'nullable|url',
            'video_platform' => 'nullable|in:youtube,vimeo',
            'new_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'course_id' => 'nullable|exists:courses,id',
            'completion_date' => 'nullable|date',
            'salary_increase_percentage' => 'nullable|numeric|min:0|max:999.99',
            'career_change_months' => 'nullable|integer|min:0',
            'display_order' => 'nullable|integer|min:0',
            'remove_images.*' => 'nullable|integer',
            'image_titles.*' => 'nullable|string|max:255',
            'image_alt_texts.*' => 'nullable|string|max:255',
            'image_orders.*' => 'nullable|integer',
        ]);

        $data = $request->all();

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old photo if exists
            if ($successStory->profile_photo) {
                $oldPath = str_replace(url('storage/'), '', $successStory->profile_photo);
                Storage::disk('public')->delete($oldPath);
            }
            $data['profile_photo'] = $this->uploadFile($request->file('profile_photo'), 'success-stories/profiles');
        }

        // Handle enhanced image operations
        $currentImages = $successStory->images ?? [];
        $currentMetadata = $successStory->image_metadata ?? [];
        
        // Handle image removals
        if ($request->filled('remove_images')) {
            $removeIndices = $request->input('remove_images');
            
            // Remove files from storage and arrays
            foreach (array_reverse($removeIndices) as $index) {
                if (isset($currentImages[$index])) {
                    $oldPath = str_replace(url('storage/'), '', $currentImages[$index]);
                    Storage::disk('public')->delete($oldPath);
                    unset($currentImages[$index]);
                    unset($currentMetadata[$index]);
                }
            }
            
            // Reindex arrays
            $currentImages = array_values($currentImages);
            $currentMetadata = array_values($currentMetadata);
        }
        
        // Update existing images metadata
        if ($request->filled('image_titles') || $request->filled('image_alt_texts') || $request->filled('image_orders')) {
            $titles = $request->input('image_titles', []);
            $altTexts = $request->input('image_alt_texts', []);
            $orders = $request->input('image_orders', []);
            
            foreach ($currentImages as $index => $imageUrl) {
                if (isset($currentMetadata[$index])) {
                    $currentMetadata[$index]['title'] = $titles[$index] ?? $currentMetadata[$index]['title'] ?? '';
                    $currentMetadata[$index]['alt_text'] = $altTexts[$index] ?? $currentMetadata[$index]['alt_text'] ?? '';
                    $currentMetadata[$index]['order'] = $orders[$index] ?? $index;
                } else {
                    $currentMetadata[$index] = [
                        'title' => $titles[$index] ?? '',
                        'alt_text' => $altTexts[$index] ?? '',
                        'order' => $orders[$index] ?? $index
                    ];
                }
            }
        }
        
        // Handle new images upload
        if ($request->hasFile('new_images')) {
            $newImageTitles = $request->input('new_image_titles', []);
            $newImageAltTexts = $request->input('new_image_alt_texts', []);
            
            foreach ($request->file('new_images') as $index => $image) {
                $imageUrl = $this->uploadFile($image, 'success-stories/gallery');
                $currentImages[] = $imageUrl;
                
                // Add metadata for new image
                $currentMetadata[] = [
                    'title' => $newImageTitles[$index] ?? '',
                    'alt_text' => $newImageAltTexts[$index] ?? '',
                    'order' => count($currentImages) - 1
                ];
            }
        }
        
        // Sort images by order if metadata exists
        if (!empty($currentMetadata)) {
            $combined = array_map(null, $currentImages, $currentMetadata);
            usort($combined, function($a, $b) {
                return ($a[1]['order'] ?? 0) <=> ($b[1]['order'] ?? 0);
            });
            
            $currentImages = array_column($combined, 0);
            $currentMetadata = array_column($combined, 1);
        }
        
        // Update data
        $data['images'] = $currentImages;
        $data['image_metadata'] = $currentMetadata;
        $data['images_count'] = count($currentImages);

        // Handle skills and achievements as arrays
        if ($request->filled('skills_gained')) {
            $data['skills_gained'] = array_filter(explode(',', $request->skills_gained));
        }

        if ($request->filled('achievements')) {
            $data['achievements'] = array_filter(explode(',', $request->achievements));
        }

        $successStory->update($data);

        \Log::info('Success Story Updated Successfully', [
            'story_id' => $successStory->id,
            'profile_photo' => $successStory->profile_photo
        ]);

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuccessStory $successStory)
    {
        // Delete associated files
        if ($successStory->profile_photo) {
            $oldPath = str_replace(url('storage/'), '', $successStory->profile_photo);
            Storage::disk('public')->delete($oldPath);
        }

        if ($successStory->images) {
            foreach ($successStory->images as $image) {
                $oldPath = str_replace(url('storage/'), '', $image);
                Storage::disk('public')->delete($oldPath);
            }
        }

        $successStory->delete();

        return redirect()->route('admin.success-stories.index')
            ->with('success', 'Success story deleted successfully!');
    }

    /**
     * Toggle featured status
     */
    public function toggleFeatured(SuccessStory $successStory)
    {
        $successStory->update(['is_featured' => !$successStory->is_featured]);

        return response()->json([
            'success' => true,
            'is_featured' => $successStory->is_featured,
            'message' => $successStory->is_featured ? 'Story marked as featured' : 'Story removed from featured'
        ]);
    }

    /**
     * Toggle published status
     */
    public function togglePublished(SuccessStory $successStory)
    {
        $successStory->update(['is_published' => !$successStory->is_published]);

        return response()->json([
            'success' => true,
            'is_published' => $successStory->is_published,
            'message' => $successStory->is_published ? 'Story published' : 'Story unpublished'
        ]);
    }

    /**
     * Remove individual image
     */
    public function removeImage(Request $request, SuccessStory $successStory)
    {
        $request->validate([
            'image_index' => 'required|integer|min:0'
        ]);
        
        $imageIndex = $request->input('image_index');
        $images = $successStory->images ?? [];
        
        if (isset($images[$imageIndex])) {
            // Delete file from storage
            $oldPath = str_replace(url('storage/'), '', $images[$imageIndex]);
            Storage::disk('public')->delete($oldPath);
            
            // Remove from model
            $successStory->removeImageByIndex($imageIndex);
            
            return response()->json([
                'success' => true,
                'message' => 'Image removed successfully'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Image not found'
        ], 404);
    }
    
    /**
     * Reorder images
     */
    public function reorderImages(Request $request, SuccessStory $successStory)
    {
        $request->validate([
            'image_orders' => 'required|array',
            'image_orders.*' => 'integer|min:0'
        ]);
        
        $newOrder = $request->input('image_orders');
        $images = $successStory->images ?? [];
        $metadata = $successStory->image_metadata ?? [];
        
        // Reorder arrays based on new order
        $reorderedImages = [];
        $reorderedMetadata = [];
        
        foreach ($newOrder as $oldIndex => $newPosition) {
            if (isset($images[$oldIndex])) {
                $reorderedImages[$newPosition] = $images[$oldIndex];
                $reorderedMetadata[$newPosition] = $metadata[$oldIndex] ?? ['title' => '', 'alt_text' => '', 'order' => $newPosition];
                $reorderedMetadata[$newPosition]['order'] = $newPosition;
            }
        }
        
        // Sort by position and reindex
        ksort($reorderedImages);
        ksort($reorderedMetadata);
        
        $successStory->update([
            'images' => array_values($reorderedImages),
            'image_metadata' => array_values($reorderedMetadata)
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Images reordered successfully'
        ]);
    }

    /**
     * Upload file helper
     */
    private function uploadFile($file, $directory)
    {
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
        $path = $file->storeAs($directory, $filename, 'public');
        return url('storage/' . $path);
    }
}
