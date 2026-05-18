<?php

namespace App\Mail;


use App\Models\UserCourse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CoursePaid extends Mailable
{
    use Queueable, SerializesModels;

    public $course;

    public function __construct(UserCourse $course)
    {
        $this->course = $course;
    }

    public function build()
    {
        return $this->subject('নতুন পেমেন্ট সাবমিশন নোটিফিকেশন')
            ->view('emails.course_alert'); // ইমেইল বডি ভিউ
    }
}
