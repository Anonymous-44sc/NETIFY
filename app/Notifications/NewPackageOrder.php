<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewPackageOrder extends Notification
{
    use Queueable;

    public $user;
    public $packageName;

    /**
     * Create a new notification instance.
     */
    public function __construct($user, $packageName)
    {
        $this->user = $user;
        $this->packageName = $packageName;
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
            'id' => $this->id,
            'title' => $this->user->name,
            'message' => 'ordered ' . $this->packageName,
            'type' => 'order',
            'created_at' => now(),
        ];
    }
}
