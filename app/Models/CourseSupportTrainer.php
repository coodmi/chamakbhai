<?php

namespace App\Models;

use App\Constants\Constants;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSupportTrainer extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function support_trainer()
    {
        return $this->belongsTo(Trainer::class)->where('trainer_type', Constants::SUPPORT_TRAINER);
    }
}
