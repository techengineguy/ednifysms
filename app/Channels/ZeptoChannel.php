<?php

namespace App\Channels;

use App\Contracts\ZeptoNotification;

class ZeptoChannel
{
    /**
     * Laravel calls this when a notification is sent via the 'zepto' channel.
     * It simply delegates to the notification's toZepto() method, which
     * handles sending and logging internally via ZeptoMailService.
     */
    public function send(object $notifiable, ZeptoNotification $notification): void
    {
        if (empty($notifiable->email)) {
            return;
        }

        $notification->toZepto($notifiable);
    }
}