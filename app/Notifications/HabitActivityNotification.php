<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class HabitActivityNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */

    protected $status_log;

    public function __construct($status_log)
    {
        $this->status_log = $status_log;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'status_log_id'=> $this->status_log->id
        ];
    }
}
