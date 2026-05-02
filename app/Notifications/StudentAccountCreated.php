<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentAccountCreated extends Notification
{
    use Queueable;

    protected $password;
    protected $student;

    /**
     * Create a new notification instance.
     */
    public function __construct($password, $student)
    {
        $this->password = $password;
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
        $loginUrl = route('student.login');

        return (new MailMessage)
                    ->subject('Welcome! Your Account Has Been Created')
                    ->greeting('Hello, ' . $notifiable->name . '!')
                    ->line('Thank you for your purchase! Your account has been automatically created.')
                    ->line('Here are your login credentials:')
                    ->line('**Email:** ' . $notifiable->email)
                    ->line('**Password:** ' . $this->password)
                    ->line('For security reasons, we recommend changing your password after your first login.')
                    ->action('Login to Your Account', $loginUrl)
                    ->line('You can now access your purchased course and track your learning progress.')
                    ->line('If you have any questions, please don\'t hesitate to contact our support team.')
                    ->line('Thank you for choosing our platform!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'student_id' => $this->student->id,
            'password_sent' => true,
            'created_at' => now(),
        ];
    }
}
