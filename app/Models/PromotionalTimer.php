<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PromotionalTimer extends Model
{
    use HasFactory;

    // Timer variant constants
    public const VARIANT_GRADIENT_GLASS = 'gradient_glass';
    public const VARIANT_SOLID_MODERN = 'solid_modern';
    public const VARIANT_ANIMATED_PULSE = 'animated_pulse';
    public const VARIANT_MINIMALIST_CLEAN = 'minimalist_clean';

    protected $fillable = [
        'title',
        'promo_text',
        'start_time',
        'end_time',
        'is_active',
        'background_color',
        'text_color',
        'variant'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_active' => 'boolean'
    ];

    /**
     * Get all available timer variants with their display names
     */
    public static function getVariantOptions()
    {
        return [
            self::VARIANT_GRADIENT_GLASS => 'Gradient Glass - Horizontal Layout (Default)',
            self::VARIANT_SOLID_MODERN => 'Card Style - Centered Layout',
            self::VARIANT_ANIMATED_PULSE => 'Notification Style - Side-by-Side',
            self::VARIANT_MINIMALIST_CLEAN => 'Split Layout - Clean Design'
        ];
    }

    /**
     * Get the display name for the current variant
     */
    public function getVariantDisplayName()
    {
        $variants = self::getVariantOptions();
        return $variants[$this->variant] ?? 'Unknown Variant';
    }

    /**
     * Get the currently active promotional timer
     */
    public static function getActiveTimer()
    {
        $now = Carbon::now();

        return self::where('is_active', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->first();
    }

    /**
     * Get all currently active promotional timers
     */
    public static function getActiveTimers()
    {
        $now = Carbon::now();

        return self::where('is_active', true)
            ->where('start_time', '<=', $now)
            ->where('end_time', '>', $now)
            ->orderBy('created_at', 'asc')
            ->get();
    }

    /**
     * Check if the timer is currently running
     */
    public function isRunning()
    {
        $now = Carbon::now();

        return $this->is_active &&
               $this->start_time <= $now &&
               $this->end_time > $now;
    }

    /**
     * Get time remaining in seconds
     */
    public function getTimeRemaining()
    {
        if (!$this->isRunning()) {
            return 0;
        }

        return Carbon::now()->diffInSeconds($this->end_time, false);
    }
}
