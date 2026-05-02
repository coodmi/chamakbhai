<?php

namespace App\Models\Job;

use App\Models\Job\Job;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assesment extends Model
{
    use HasFactory;
    protected $table = 'job_assesments';
    protected $guarded = [];

    public function job(){
        return $this->belongsTo(Job::class);
    }
}
