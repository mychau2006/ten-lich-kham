<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NhacLichHenMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public array $duLieu
    ) {
    }

    public function build()
    {
        return $this
            ->subject('Nhắc lịch khám - Phòng khám Đa khoa')
            ->view('emails.nhac-lich-hen');
    }
}