<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SmtpSettings extends Model
{
    use HasFactory;

    protected $fillable = [
        'smtp_host',
        'smtp_port',
        'smtp_username',
        'smtp_password',
        'smtp_encryption',
        'from_email',
        'from_name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'smtp_port' => 'integer',
    ];

    /**
     * Get the active SMTP settings.
     */
    public static function getActive()
    {
        return static::where('is_active', true)->first();
    }

    /**
     * Set this SMTP setting as active and deactivate others.
     */
    public function setAsActive()
    {
        // Deactivate all other settings
        static::where('id', '!=', $this->id)->update(['is_active' => false]);
        
        // Activate this setting
        $this->update(['is_active' => true]);
    }
}
