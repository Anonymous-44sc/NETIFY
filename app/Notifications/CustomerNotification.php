<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class CustomerNotification extends Notification
{
    use Queueable;

    protected $type;
    protected $title;
    protected $message;
    protected $url;

    public function __construct(string $type, string $title, string $message, string $url = '#')
    {
        $this->type = $type;
        $this->title = $title;
        $this->message = $message;
        $this->url = $url;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type' => $this->type,        // payment, ticket, info
            'title' => $this->title,
            'message' => $this->message,
            'url' => $this->url,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
