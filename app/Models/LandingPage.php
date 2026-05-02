<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class LandingPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'slug',
        'custom_title',
        'custom_description',
        'custom_thumbnail',
        'highlights',
        'cta_text',
        'cta_url',
        'redirect_url',
        'is_active',
        // Enhanced content management fields
        'hero_badge_text',
        'hero_subtitle',
        'lead_form_title',
        'lead_form_subtitle',
        'lead_form_button_text',
        'lead_form_privacy_text',
        'lead_form_badge',
        'benefits_section_title',
        'benefits_section_subtitle',
        'benefits_content',
        'testimonials_section_title',
        'testimonials_section_subtitle',
        'custom_testimonials',
        'instructor_section_title',
        'instructor_section_subtitle',
        'instructor_highlights',
        'faq_section_title',
        'faq_section_subtitle',
        'custom_faqs',
        'final_cta_title',
        'final_cta_subtitle',
        'final_cta_button_text',
        // Mobile bottom bar customization
        'mobile_bar_custom_text',
        'mobile_bar_button_text',
        'mobile_bar_show_price',
        'mobile_bar_price_format',
    ];

    protected $casts = [
        'highlights' => 'array',
        'is_active' => 'boolean',
        'benefits_content' => 'array',
        'custom_testimonials' => 'array',
        'instructor_highlights' => 'array',
        'custom_faqs' => 'array',
        'mobile_bar_show_price' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = $model->custom_title ?: ($model->course?->title ?? Str::random(6));
                $model->slug = Str::slug($base);
            }
        });

        static::updating(function ($model) {
            if ($model->isDirty('custom_title') && empty($model->slug)) {
                $model->slug = Str::slug($model->custom_title);
            }
        });
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function leads()
    {
        return $this->hasMany(LandingLead::class);
    }

    public function getDisplayTitleAttribute()
    {
        return $this->custom_title ?: $this->course?->title;
    }

    public function getDisplayDescriptionAttribute()
    {
        return $this->custom_description ?: $this->course?->description;
    }
}

