<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class StudentRegistered extends Notification
{
    use Queueable;
    public $token;
    public $student;

    /**
     * Create a new notification instance.
     */
    public function __construct($token, $student)
    {
            $this->token = $token;
            $this->student = $student;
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
        $verificationUrl = url('/verify-email?token=' . $this->token . '&student_id=' . $this->student->id);

        return (new MailMessage)
                    ->subject('Email Verification')
                    ->greeting('Hello, ' . $notifiable->first_name . '!')
                    ->line('Thank you for registering with us. Please verify your email address.')
                    ->action('Verify Email', $verificationUrl)
                    ->line('If you did not create an account, no further action is required.')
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
