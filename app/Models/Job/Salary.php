<?php

namespace App\Models\Job;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Job\Job;
use Database\Factories\SalaryFactory;

class Salary extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return SalaryFactory::new();
    }

    public function jobs()
    {
        return $this->hasMany(Job::class);
    }
}
