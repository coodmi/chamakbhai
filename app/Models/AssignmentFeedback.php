<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentFeedback extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'assignment_feedbacks';

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function assignment(){
        return $this->belongsTo(Assignment::class);
    }

    public function student(){
        return $this->belongsTo(Student::class);
    }

    public function trainer(){
        return $this->belongsTo(Trainer::class);
    }

    public function parent(){
        return $this->belongsTo(AssignmentFeedback::class, 'parent_id');
    }

    public function replies(){
        return $this->hasMany(AssignmentFeedback::class, 'parent_id');
    }

    // Scope for discussion messages only
    public function scopeDiscussion($query)
    {
        return $query->where('message_type', 'discussion');
    }

    // Scope for feedback messages only
    public function scopeFeedback($query)
    {
        return $query->where('message_type', 'feedback');
    }

    // Scope for unread messages
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    // Get sender name
    public function getSenderNameAttribute()
    {
        if ($this->sender_type === 'student' && $this->student) {
            return $this->student->name;
        } elseif ($this->sender_type === 'trainer' && $this->trainer) {
            // Check if trainer has first_name and last_name or just name
            if (isset($this->trainer->first_name) && isset($this->trainer->last_name)) {
                return $this->trainer->first_name . ' ' . $this->trainer->last_name;
            } else {
                return $this->trainer->name ?? 'Trainer';
            }
        }
        return 'Unknown';
    }

    // Get sender avatar
    public function getSenderAvatarAttribute()
    {
        if ($this->sender_type === 'student' && $this->student) {
            return $this->student->avatar ?? asset('frontend/assets/images/default-avatar.png');
        } elseif ($this->sender_type === 'trainer' && $this->trainer) {
            return $this->trainer->avatar ?? asset('frontend/assets/images/default-avatar.png');
        }
        return asset('frontend/assets/images/default-avatar.png');
    }
}
