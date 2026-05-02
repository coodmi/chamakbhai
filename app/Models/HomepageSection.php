<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomepageSection extends Model
{
    use HasFactory;

    protected $fillable = [
        'section_name',
        'is_active',
        'title',
        'subtitle',
        'description',
        'content',
        'settings',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'content' => 'array',
        'settings' => 'array',
        'sort_order' => 'integer'
    ];

    /**
     * Scope to get active sections
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to order by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get section by name
     */
    public function scopeByName($query, $name)
    {
        return $query->where('section_name', $name);
    }
}
