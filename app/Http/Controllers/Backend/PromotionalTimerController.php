<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PromotionalTimer;
use Illuminate\Http\Request;

class PromotionalTimerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['getActiveTimer']);
    }

    public function index()
    {
        $timers = PromotionalTimer::orderBy('created_at', 'desc')->paginate(10);
        return view('backend.pages.promotional-timer.index', compact('timers'));
    }

    public function create()
    {
        return view('backend.pages.promotional-timer.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'promo_text' => 'required|string',
            'end_time' => 'required|date|after:now',
            'variant' => 'required|in:gradient_glass,solid_modern,animated_pulse,minimalist_clean',
            'background_color' => 'nullable|string|max:7',
            'text_color' => 'nullable|string|max:7'
        ]);

        PromotionalTimer::create([
            'title' => $request->title,
            'promo_text' => $request->promo_text,
            'start_time' => now(), // Set start time to current timestamp
            'end_time' => $request->end_time,
            'is_active' => $request->has('is_active'),
            'variant' => $request->variant,
            'background_color' => $request->background_color ?? '#9144ff',
            'text_color' => $request->text_color ?? '#ffffff'
        ]);

        return redirect()->route('admin.promotional-timer.index')
            ->with('success', 'Promotional timer created successfully.');
    }

    public function edit(PromotionalTimer $promotionalTimer)
    {
        return view('backend.pages.promotional-timer.edit', compact('promotionalTimer'));
    }

    public function update(Request $request, PromotionalTimer $promotionalTimer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'promo_text' => 'required|string',
            'end_time' => 'required|date|after:now',
            'variant' => 'required|in:gradient_glass,solid_modern,animated_pulse,minimalist_clean',
            'background_color' => 'nullable|string|max:7',
            'text_color' => 'nullable|string|max:7'
        ]);

        $promotionalTimer->update([
            'title' => $request->title,
            'promo_text' => $request->promo_text,
            // Keep existing start_time - don't modify it during updates
            'end_time' => $request->end_time,
            'is_active' => $request->has('is_active'),
            'variant' => $request->variant,
            'background_color' => $request->background_color ?? '#9144ff',
            'text_color' => $request->text_color ?? '#ffffff'
        ]);

        return redirect()->route('admin.promotional-timer.index')
            ->with('success', 'Promotional timer updated successfully.');
    }

    public function destroy(PromotionalTimer $promotionalTimer)
    {
        $promotionalTimer->delete();

        return redirect()->route('admin.promotional-timer.index')
            ->with('success', 'Promotional timer deleted successfully.');
    }

    public function toggle(PromotionalTimer $promotionalTimer)
    {
        $promotionalTimer->update([
            'is_active' => !$promotionalTimer->is_active
        ]);

        $status = $promotionalTimer->is_active ? 'activated' : 'deactivated';

        return redirect()->back()
            ->with('success', "Promotional timer {$status} successfully.");
    }

    /**
     * API endpoint to get active timer data for frontend
     */
    public function getActiveTimer()
    {
        $timers = PromotionalTimer::getActiveTimers();

        if ($timers->isEmpty()) {
            return response()->json(['enabled' => false]);
        }

        // Format all active timers for frontend
        $formattedTimers = $timers->map(function ($timer) {
            return [
                'id' => $timer->id,
                'title' => $timer->title,
                'promoText' => $timer->promo_text,
                'endTime' => $timer->end_time->toISOString(),
                'variant' => $timer->variant,
                'backgroundColor' => $timer->background_color,
                'textColor' => $timer->text_color
            ];
        });

        return response()->json([
            'enabled' => true,
            'timers' => $formattedTimers,
            'count' => $timers->count()
        ]);
    }
}
