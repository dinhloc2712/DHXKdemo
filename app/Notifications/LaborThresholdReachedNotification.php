<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LaborThresholdReachedNotification extends Notification
{
    use Queueable;

    protected $worker;
    protected $messageText;

    public function __construct($worker, $messageText)
    {
        $this->worker = $worker;
        $this->messageText = $messageText;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'worker_id' => $this->worker->id,
            'worker_name' => $this->worker->name,
            'message' => $this->messageText,
            'title' => 'Thông báo mốc công lao động',
        ];
    }
}
