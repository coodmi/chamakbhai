<?php

namespace App\Models\Job;

use Database\Factories\CompanyTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompanyType extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return CompanyTypeFactory::new();
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'company_id', 'id');
    }
}