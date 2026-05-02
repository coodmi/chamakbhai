<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AssignmentDeadlineNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $assignment;
    protected $daysUntilDeadline;

    /**
     * Create a new notification instance.
     */
    public function __construct($assignment, $daysUntilDeadline)
    {
        $this->assignment = $assignment;
        $this->daysUntilDeadline = $daysUntilDeadline;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Check if student has assignment deadlines enabled
        $settings = $notifiable->notificationSettings;
        if (!$settings || !$settings->assignment_deadlines) {
            return [];
        }

        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $subject = $this->daysUntilDeadline <= 1 
            ? 'Assignment Due Today: ' . $this->assignment->title
            : 'Assignment Due in ' . $this->daysUntilDeadline . ' days: ' . $this->assignment->title;

        $urgencyMessage = $this->daysUntilDeadline <= 1
            ? 'This assignment is due today! Please submit it as soon as possible.'
            : "This assignment is due in {$this->daysUntilDeadline} days. Don't forget to submit it on time.";

        return (new MailMessage)
                    ->subject($subject)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('This is a reminder about your upcoming assignment deadline.')
                    ->line('**Assignment:** ' . $this->assignment->title)
                    ->line('**Due Date:** ' . $this->assignment->deadline->format('M d, Y at h:i A'))
                    ->line($urgencyMessage)
                    ->action('View Assignment', route('assignment.show', [$this->assignment->id, $this->assignment->slug]))
                    ->line('Good luck with your assignment!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'assignment_id' => $this->assignment->id,
            'assignment_title' => $this->assignment->title,
            'deadline' => $this->assignment->deadline,
            'days_until_deadline' => $this->daysUntilDeadline,
        ];
    }
}
