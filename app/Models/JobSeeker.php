<?php

namespace App\Models;

use App\Traits\HasAvatar;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class JobSeeker extends Authenticatable
{
    use HasFactory, Notifiable, HasAvatar;

    protected $guarded = [];

    public function getFullNameAttribute()
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_seeker_skills');
    }
    public function resume()
    {
        return $this->hasOne(Resume::class);
    }
}
