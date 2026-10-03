<?php

namespace app\Core;

use app\Models\Setting;

class MailService
{
    /**
     * Send email respecting the 500/day hard cap.
     */
    public static function send($to, $subject, $body)
    {
        $dailySentCount = Setting::get('daily_email_count_' . date('Y-m-d'), 0);
        $quota = Setting::get('daily_email_quota', 500);

        if ($dailySentCount >= $quota) {
            error_log("Email Quota Exceeded. Could not send to: $to");
            return false;
        }

        $fromEmail = Setting::get('smtp_sender_email', 'noreply@crmpro.local');
        $fromName = Setting::get('smtp_sender_name', 'CRM Pro');

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: $fromName <$fromEmail>" . "\r\n";

        // Since external libraries like PHPMailer via Composer are forbidden,
        // we use standard mail() configured on cPanel servers or stub it if not available.
        $success = @mail($to, $subject, $body, $headers);

        if ($success) {
            Setting::set('daily_email_count_' . date('Y-m-d'), $dailySentCount + 1, 'Operations');
        }

        return $success;
    }
}
