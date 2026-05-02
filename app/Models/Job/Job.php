<?php

namespace App\Models\Job;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Job\Department;
use App\Models\Job\Salary;
use App\Models\AppliedJob;
use App\Models\Recruiter;
use Database\Factories\JobFactory;

class Job extends Authenticatable
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return JobFactory::new();
    }

    public function department()
    {
        return $this->belongsTo(Department::class, 'dept_id', 'id');
    }

    public function salary()
    {
        return $this->belongsTo(Salary::class, 'salary_id','id');
    }

    public function company()
    {
        return $this->belongsTo(CompanyType::class, 'company_id','id');
    }

    public function role()
    {
        return $this->belongsTo(RoleCategory::class, 'role_id','id');
    }

    public function user()
    {
        return $this->belongsTo(Recruiter::class, 'user_id');
    }

    public function appliedJobs()
    {
        return $this->hasMany(AppliedJob::class, 'job_id');
    }

}
