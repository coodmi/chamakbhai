<?php

namespace App\Models\Job;

use Database\Factories\RoleCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoleCategory extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected static function newFactory()
    {
        return RoleCategoryFactory::new();
    }

    public function jobs()
    {
        return $this->hasMany(Job::class, 'role_id', 'id');
    }
}