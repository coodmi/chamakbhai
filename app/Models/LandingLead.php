<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LandingLead extends Model
{
    use HasFactory;

    protected $fillable = [
        'landing_page_id',
        'popup_id',
        'course_id',
        'name',
        'email',
        'whatsapp_number',
        'source',
        'message',
        'ip_address',
        'user_agent',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'utm_term',
        'utm_content',
    ];

    public function landingPage()
    {
        return $this->belongsTo(LandingPage::class);
    }

    public function popup()
    {
        return $this->belongsTo(Popup::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}

