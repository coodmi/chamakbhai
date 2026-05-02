<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BundleFaq extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_bundle_id',
        'question',
        'answer',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the course bundle that owns the FAQ.
     */
    public function courseBundle()
    {
        return $this->belongsTo(CourseBundle::class);
    }

    /**
     * Scope to order FAQs by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
