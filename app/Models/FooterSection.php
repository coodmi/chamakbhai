<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FooterSection extends Model
{
    use HasFactory;

    protected $guarded = [];


    public function children()
    {
        return $this->hasMany(FooterChild::class, 'footer_section_id');
    }
}
