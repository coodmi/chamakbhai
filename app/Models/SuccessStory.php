<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SuccessStory extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_name',
        'student_email',
        'profile_photo',
        'designation',
        'company',
        'location',
        'course_id',
        'program_completed',
        'completion_date',
        'testimonial_content',
        'rating',
        'content_type',
        'video_url',
        'video_platform',
        'video_thumbnail',
        'images',
        'image_metadata',
        'images_count',
        'previous_role',
        'current_role',
        'salary_increase_percentage',
        'career_change_months',
        'skills_gained',
        'achievements',
        'is_featured',
        'is_published',
        'display_order',
        'category',
        'slug',
        'meta_title',
        'meta_description',
    ];

    protected $casts = [
        'images' => 'array',
        'image_metadata' => 'array',
        'skills_gained' => 'array',
        'achievements' => 'array',
        'completion_date' => 'date',
        'salary_increase_percentage' => 'decimal:2',
        'rating' => 'decimal:1',
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'images_count' => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $model->slug = Str::slug($model->student_name . '-' . Str::random(6));
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('student_name') && empty($model->slug)) {
                $model->slug = Str::slug($model->student_name . '-' . Str::random(6));
            }
        });
    }

    // Relationships
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    // Scopes
    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order', 'asc')->orderBy('created_at', 'desc');
    }

    // Accessors
    public function getVideoEmbedUrlAttribute()
    {
        if (!$this->video_url) {
            return null;
        }

        if ($this->video_platform === 'youtube') {
            // Extract YouTube video ID and create embed URL
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches);
            return isset($matches[1]) ? "https://www.youtube.com/embed/{$matches[1]}" : null;
        }

        if ($this->video_platform === 'vimeo') {
            // Extract Vimeo video ID and create embed URL
            preg_match('/vimeo\.com\/(\d+)/', $this->video_url, $matches);
            return isset($matches[1]) ? "https://player.vimeo.com/video/{$matches[1]}" : null;
        }

        return $this->video_url;
    }

    public function getFormattedCategoryAttribute()
    {
        return ucwords(str_replace('_', ' ', $this->category));
    }

    public function getExcerptAttribute()
    {
        return Str::limit(strip_tags($this->testimonial_content), 150);
    }

    public function getReadTimeAttribute()
    {
        $wordCount = str_word_count(strip_tags($this->testimonial_content));
        $readTime = ceil($wordCount / 200); // Average reading speed
        return max(1, $readTime);
    }

    // Static methods
    public static function getCategories()
    {
        return [
            'career_change' => 'Career Change',
            'skill_upgrade' => 'Skill Upgrade',
            'promotion' => 'Promotion',
            'freelancing' => 'Freelancing',
            'entrepreneurship' => 'Entrepreneurship',
            'other' => 'Other'
        ];
    }

    public static function getContentTypes()
    {
        return [
            'text' => 'Text Only',
            'video' => 'Video Only',
            'mixed' => 'Text & Video'
        ];
    }

    public static function getVideoPlatforms()
    {
        return [
            'youtube' => 'YouTube',
            'vimeo' => 'Vimeo'
        ];
    }

    // Image handling methods
    public function getImagesWithMetadata()
    {
        if (!$this->images || !is_array($this->images)) {
            return [];
        }

        $images = $this->images;
        $metadata = $this->image_metadata ?? [];
        
        return collect($images)->map(function ($url, $index) use ($metadata) {
            return [
                'url' => $url,
                'title' => $metadata[$index]['title'] ?? '',
                'alt_text' => $metadata[$index]['alt_text'] ?? '',
                'order' => $metadata[$index]['order'] ?? $index,
                'index' => $index
            ];
        })->sortBy('order')->values()->toArray();
    }

    public function updateImagesMetadata($imageData)
    {
        $this->image_metadata = $imageData;
        $this->images_count = count($this->images ?? []);
        $this->save();
    }

    public function removeImageByIndex($index)
    {
        $images = $this->images ?? [];
        $metadata = $this->image_metadata ?? [];
        
        if (isset($images[$index])) {
            // Remove the image from storage if needed (handled in controller)
            unset($images[$index]);
            unset($metadata[$index]);
            
            // Reindex arrays
            $this->images = array_values($images);
            $this->image_metadata = array_values($metadata);
            $this->images_count = count($this->images);
            $this->save();
            
            return true;
        }
        
        return false;
    }

    public function getVideoThumbnailAttribute()
    {
        if ($this->attributes['video_thumbnail']) {
            return $this->attributes['video_thumbnail'];
        }
        
        // Auto-generate thumbnail URL for YouTube videos
        if ($this->video_url && $this->video_platform === 'youtube') {
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->video_url, $matches);
            if (isset($matches[1])) {
                return "https://img.youtube.com/vi/{$matches[1]}/maxresdefault.jpg";
            }
        }
        
        return null;
    }
}
