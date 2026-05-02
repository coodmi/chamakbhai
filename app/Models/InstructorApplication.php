<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InstructorApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'full_name',
        'email',
        'phone',
        'address',
        'linkedin_profile',
        'expertise_area',
        'years_of_experience',
        'fiverr_upwork_profile',
        'why_join',
        'portfolio',
        'status',
        'admin_notes'
    ];

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending</span>',
            'approved' => '<span class="badge badge-success">Approved</span>',
            'rejected' => '<span class="badge badge-danger">Rejected</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge badge-secondary">Unknown</span>';
    }

    public function getExpertiseAreasAttribute()
    {
        $areas = [
            'digital_marketing' => 'Digital Marketing',
            'web_development' => 'Web Development',
            'graphic_design' => 'Graphic Design',
            'freelancing' => 'Freelancing',
            'other' => 'Other'
        ];

        return $areas[$this->expertise_area] ?? $this->expertise_area;
    }
}
