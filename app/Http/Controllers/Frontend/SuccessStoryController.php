<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\SuccessStory;
use App\Models\Course;
use Illuminate\Http\Request;

class SuccessStoryController extends Controller
{
    public function index(Request $request)
    {
        $successStories = SuccessStory::with('course')
            ->published()
            ->ordered()
            ->paginate(9);

        return view('frontend.success-stories.index', compact('successStories'));
    }

    public function show($slug)
    {
        $successStory = SuccessStory::with('course')->where('slug', $slug)->published()->firstOrFail();

        // Get related stories (same category, excluding current)
        $relatedStories = SuccessStory::with('course')
            ->published()
            ->where('category', $successStory->category)
            ->where('id', '!=', $successStory->id)
            ->ordered()
            ->take(3)
            ->get();

        // If not enough related stories, get random ones
        if ($relatedStories->count() < 3) {
            $additionalStories = SuccessStory::with('course')
                ->published()
                ->where('id', '!=', $successStory->id)
                ->whereNotIn('id', $relatedStories->pluck('id'))
                ->inRandomOrder()
                ->take(3 - $relatedStories->count())
                ->get();

            $relatedStories = $relatedStories->merge($additionalStories);
        }

        return view('frontend.success-stories.show', compact('successStory', 'relatedStories'));
    }


}
