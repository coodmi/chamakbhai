<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CourseAnnouncementNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $course;
    protected $announcement;

    /**
     * Create a new notification instance.
     */
    public function __construct($course, $announcement)
    {
        $this->course = $course;
        $this->announcement = $announcement;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Check if student has course announcements enabled
        $settings = $notifiable->notificationSettings;
        if (!$settings || !$settings->course_announcements) {
            return [];
        }

        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('New Course Announcement: ' . $this->course->title)
                    ->greeting('Hello ' . $notifiable->name . '!')
                    ->line('We have an important announcement about your course: **' . $this->course->title . '**')
                    ->line($this->announcement)
                    ->action('View Course', url('/course/' . $this->course->id . '/view'))
                    ->line('Thank you for being part of our learning community!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'course_id' => $this->course->id,
            'course_title' => $this->course->title,
            'announcement' => $this->announcement,
        ];
    }
}
