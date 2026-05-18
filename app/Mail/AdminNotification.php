<?php

namespace App\Mail;

use App\Models\GuestExam;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $guest;

    public function __construct(GuestExam $guest)
    {
        $this->guest = $guest;
    }

    public function build()
    {
        return $this->subject('নতুন পেমেন্ট সাবমিশন নোটিফিকেশন')
            ->view('emails.admin_alert'); // ইমেইল বডি ভিউ
    }
}
