<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationEmail;

class SendCustomVerificationEmail
{
    public function handle(Registered $event)
    {
        $user = $event->user;
        Mail::to($user->email)->send(new VerificationEmail($user));
    }
}
