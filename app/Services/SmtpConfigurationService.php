<?php

namespace App\Services;

use App\Models\SmtpSettings;
use Illuminate\Support\Facades\Config;

class SmtpConfigurationService
{
    /**
     * Apply SMTP settings from database to Laravel mail configuration.
     */
    public static function applySmtpSettings()
    {
        $smtpSettings = SmtpSettings::getActive();
        
        if ($smtpSettings) {
            Config::set('mail.mailers.smtp.host', $smtpSettings->smtp_host);
            Config::set('mail.mailers.smtp.port', $smtpSettings->smtp_port);
            Config::set('mail.mailers.smtp.username', $smtpSettings->smtp_username);
            Config::set('mail.mailers.smtp.password', $smtpSettings->smtp_password);
            Config::set('mail.mailers.smtp.encryption', $smtpSettings->smtp_encryption === 'none' ? null : $smtpSettings->smtp_encryption);
            Config::set('mail.from.address', $smtpSettings->from_email);
            Config::set('mail.from.name', $smtpSettings->from_name);
        }
    }
}
