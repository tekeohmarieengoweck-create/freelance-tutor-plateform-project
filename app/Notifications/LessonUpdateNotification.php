<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;

class LessonUpdateNotification extends Notification
{
    use Queueable;

    public $title;
    public $message;
    public $icon;
    public $url;

    /**
     * @param string $title    Short headline, e.g. "New Booking"
     * @param string $message  Detail text, e.g. "John booked a Math lesson"
     * @param string $icon     Bootstrap icon class, e.g. "bi-calendar-plus"
     * @param string $url      Where clicking the notification should go
     */
    public function __construct($title, $message, $icon = 'bi-bell-fill', $url = '#')
    {
        $this->title   = $title;
        $this->message = $message;
        $this->icon    = $icon;
        $this->url     = $url;
    }

    public function via($notifiable)
    {
        // Database only for now (no mail server set up yet)
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'icon'    => $this->icon,
            'url'     => $this->url,
        ];
    }
}