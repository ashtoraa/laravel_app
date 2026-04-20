<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\BroadcastMessage;

class PropertyMatched extends Notification implements ShouldQueue

{
    use Queueable;

    protected $property;

    public function __construct($property)
    {
        $this->property = $property;
    }

    public function via($notifiable)
    {
        return ['database', 'broadcast']; // database + pusher
    }

    public function toDatabase($notifiable)
    {
        return [
            'title' => 'تم إضافة عقار جديد يناسب بحثك',
            'property_id' => $this->property->id,
            'location' => $this->property->location,
            'price' => $this->property->price,
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'title' => 'تم إضافة عقار جديد يناسب بحثك',
            'property_id' => $this->property->id,
            'location' => $this->property->location,
            'price' => $this->property->price,
        ]);
    }
}
