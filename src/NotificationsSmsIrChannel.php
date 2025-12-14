<?php

namespace SmsIr\Notifications;

use SmsIr\Facades\SmsIr;
use Illuminate\Notifications\Notification;

class SmsIrChannel
{
    public function send($notifiable, Notification $notification)
    {
        $data = $notification->toSmsIr($notifiable);
        SmsIr::send($data['mobile'], $data['message']);
    }
}
