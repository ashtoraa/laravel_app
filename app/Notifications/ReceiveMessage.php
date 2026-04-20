<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;


class ReceiveMessage extends Notification implements ShouldQueue
{
    use Queueable;

    protected $message;

    public function __construct($message)
    {
        $this->message = $message;
    }

    // قنوات الإشعار: database + broadcast
    public function via($notifiable)
    {
        return ['database', 'broadcast'];
    }

    // تخزين في قاعدة البيانات
    public function toDatabase($notifiable)
    {
        return [
            'title' => 'رسالة جديدة',
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'content' => $this->message->content,
        ];
    }

    // البث عبر Pusher
    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'رسالة جديدة',
            'message_id' => $this->message->id,
            'sender_id' => $this->message->sender_id,
            'content' => $this->message->content,
        ]);
    }
}
