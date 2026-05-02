<?php

namespace App\Models\Job;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Job\Job;
use Database\Factories\DepartmentFactory;
use Database\Factories\SalaryFactory;

class Department extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return DepartmentFactory::new();
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'dept_id', 'id');
    }

}