<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Popup extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'is_active',
        'trigger_type',
        'trigger_time',
        'trigger_scroll',
        'display_frequency',
        'display_duration',
        'show_close_button',
        'overlay_clickable',
        'popup_size',
        'popup_position',
        'background_color',
        'text_color',
        'button_color',
        'include_lead_form',
        'form_title',
        'form_subtitle',
        'button_text',
        'success_message',
        'target_pages',
        'show_on_all_pages',
        'exclude_pages',
        'target_landing_pages',
        'views_count',
        'submissions_count',
        'use_custom_thank_you_page',
        'thank_you_page_title',
        'thank_you_page_subtitle',
        'thank_you_page_content',
        'thank_you_page_button_text',
        'thank_you_page_button_url',
        'thank_you_page_background_color',
        'thank_you_page_text_color',
        'thank_you_page_button_color'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_close_button' => 'boolean',
        'overlay_clickable' => 'boolean',
        'include_lead_form' => 'boolean',
        'show_on_all_pages' => 'boolean',
        'use_custom_thank_you_page' => 'boolean',
        'target_pages' => 'array',
        'exclude_pages' => 'array',
        'target_landing_pages' => 'array',
        'trigger_time' => 'integer',
        'trigger_scroll' => 'integer',
        'display_duration' => 'integer',
        'views_count' => 'integer',
        'submissions_count' => 'integer'
    ];

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCurrentPage($query, $currentPage)
    {
        return $query->where(function ($q) use ($currentPage) {
            // Show on all pages is checked
            $q->where('show_on_all_pages', true)
              // OR current page is in target_pages
              ->orWhere(function ($subQuery) use ($currentPage) {
                  $subQuery->whereJsonContains('target_pages', $currentPage);
              })
              // OR current route is a landing page and it's in target_landing_pages
              ->orWhere(function ($subQuery) use ($currentPage) {
                  // Extract landing page slug from route if it's a landing page route
                  if (strpos($currentPage, '/landing/') === 0) {
                      $landingSlug = str_replace('/landing/', '', $currentPage);
                      $subQuery->whereJsonContains('target_landing_pages', $landingSlug);
                  }
              });
        })->where(function ($q) use ($currentPage) {
            // Exclude pages that are in exclude_pages
            $q->whereNull('exclude_pages')
              ->orWhere(function ($subQuery) use ($currentPage) {
                  $subQuery->whereJsonDoesntContain('exclude_pages', $currentPage);
              });
        });
    }

    // Helper Methods
    public function incrementViews()
    {
        $this->increment('views_count');
    }

    public function incrementSubmissions()
    {
        $this->increment('submissions_count');
    }

    public function getTriggerDelayAttribute()
    {
        if ($this->trigger_type === 'time') {
            return $this->trigger_time * 1000; // Convert to milliseconds
        }
        
        return 0;
    }

    public function getScrollPercentageAttribute()
    {
        if (in_array($this->trigger_type, ['scroll', 'both'])) {
            return $this->trigger_scroll;
        }
        
        return 0;
    }

    public function shouldShowOnPage($currentRoute)
    {
        if (!$this->is_active) {
            return false;
        }

        if ($this->show_on_all_pages) {
            // Check if current page is in exclude list
            if ($this->exclude_pages && in_array($currentRoute, $this->exclude_pages)) {
                return false;
            }
            return true;
        }

        // Check if current page is in target pages
        if ($this->target_pages && in_array($currentRoute, $this->target_pages)) {
            return true;
        }

        return false;
    }

    public function getDisplayConfigAttribute()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'triggerType' => $this->trigger_type,
            'triggerTime' => $this->trigger_delay,
            'scrollPercentage' => $this->scroll_percentage,
            'displayFrequency' => $this->display_frequency,
            'displayDuration' => $this->display_duration,
            'showCloseButton' => $this->show_close_button,
            'overlayClickable' => $this->overlay_clickable,
            'popupSize' => $this->popup_size,
            'popupPosition' => $this->popup_position,
            'backgroundColor' => $this->background_color,
            'textColor' => $this->text_color,
            'buttonColor' => $this->button_color,
            'includeLeadForm' => $this->include_lead_form,
            'formTitle' => $this->form_title,
            'formSubtitle' => $this->form_subtitle,
            'buttonText' => $this->button_text,
            'successMessage' => $this->success_message,
            'useCustomThankYouPage' => $this->use_custom_thank_you_page
        ];
    }
}
