<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentBillingInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'billing_name',
        'billing_address',
        'billing_city',
        'billing_state',
        'billing_postal_code',
        'billing_country',
        'auto_populate_checkout',
    ];

    protected $casts = [
        'auto_populate_checkout' => 'boolean',
    ];

    /**
     * Get the student that owns the billing information.
     */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
