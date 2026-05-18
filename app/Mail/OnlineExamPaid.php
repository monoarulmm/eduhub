<?php

namespace App\Mail;

use App\Models\ExamAttempt; // Exam এর বদলে ExamAttempt
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OnlineExamPaid extends Mailable
{
    use Queueable, SerializesModels;

    public $attempt; // প্রপার্টি পরিবর্তন

    public function __construct(ExamAttempt $attempt) // টাইপ-হিন্ট আপডেট
    {
        $this->attempt = $attempt;
    }

    public function build()
    {
        return $this->subject('নতুন পেমেন্ট সাবমিশন নোটিফিকেশন')
            ->view('emails.onlineExam_alert');
    }
}
