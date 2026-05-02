<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessionTopic extends Model
{
    use HasFactory;

    protected $guarded = [];


    public function lession()
    {
        return $this->belongsTo(Lesson::class);
    }
}
