<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BatchModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'module_id',
        'is_active',
        'custom_title',
        'custom_description',
        'sort_order',
        'available_from',
        'available_until',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'available_from' => 'date',
        'available_until' => 'date',
    ];

    /**
     * Get the batch that owns this module assignment.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the module that is assigned to the batch.
     */
    public function module()
    {
        return $this->belongsTo(CourseModule::class, 'module_id');
    }

    /**
     * Get the effective title (custom or original).
     */
    public function getEffectiveTitleAttribute()
    {
        return $this->custom_title ?: $this->module->module_title;
    }

    /**
     * Get the effective description (custom or original).
     */
    public function getEffectiveDescriptionAttribute()
    {
        return $this->custom_description ?: $this->module->module_description;
    }

    /**
     * Check if the module is currently available.
     */
    public function isAvailable()
    {
        $now = now()->toDateString();
        
        if ($this->available_from && $now < $this->available_from) {
            return false;
        }
        
        if ($this->available_until && $now > $this->available_until) {
            return false;
        }
        
        return $this->is_active;
    }

    /**
     * Scope to get only active batch modules.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get available batch modules.
     */
    public function scopeAvailable($query)
    {
        $now = now()->toDateString();
        
        return $query->where('is_active', true)
                    ->where(function ($q) use ($now) {
                        $q->whereNull('available_from')
                          ->orWhere('available_from', '<=', $now);
                    })
                    ->where(function ($q) use ($now) {
                        $q->whereNull('available_until')
                          ->orWhere('available_until', '>=', $now);
                    });
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
