<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class MembersImported extends Notification
{
    public function __construct(private int $count, private int $failed)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['count' => $this->count, 'failed' => $this->failed];
    }
}
