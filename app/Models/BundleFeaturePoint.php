<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BundleFeaturePoint extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_bundle_id',
        'title',
        'description',
        'icon',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the course bundle that owns the feature point.
     */
    public function courseBundle()
    {
        return $this->belongsTo(CourseBundle::class);
    }

    /**
     * Scope to order feature points by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
