<?php

namespace SmsIr\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use SmsIr\Facades\SmsIr;

class SendSmsJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $mobile,
        public string $message
    ) {}

    public function handle()
    {
        SmsIr::send($this->mobile, $this->message);
    }
}
