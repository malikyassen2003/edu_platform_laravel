<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class NewMessageNotification extends Notification
{
    use Queueable;

    public $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => 'لديك رسالة جديدة: ' . $this->message->message,
            'user_id' => $this->message->user_id,
            'receiver_id' => $this->message->receiver_id,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'message' => 'لديك رسالة جديدة: ' . $this->message->message,
            'user_id' => $this->message->user_id,
        ]);
    }
}