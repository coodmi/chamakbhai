<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RecruiterOtp extends Notification
{
    use Queueable;
    public $otp;
    public $recruiter;

    /**
     * Create a new notification instance.
     */
    public function __construct($otp, $recruiter)
    {
            $this->otp = $otp;
            $this->recruiter = $recruiter;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Password Reset OTP')
                    ->greeting('Hello, ' . $notifiable->first_name . '!')
                    ->line('You have requested to reset your password. Please use the following OTP to complete the process:')
                    ->line('**' . $this->otp . '**') // Display the OTP prominently
                    ->line('This OTP is valid for 5 minutes')
                    ->line('If you did not request a password reset, please ignore this email.')
                    ->line('Thank you for using our application!');
    }


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}

