<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;

class ContactController extends Controller
{
    public function sendEmail(Request $request)
    {
        // Debug করার জন্য সাময়িক
        // dd($request->all());

        $details = [
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'subject' => $request->subject,
            'msg'     => $request->msg,
        ];

        Mail::to('monoartasik.cse@gmail.com')->send(new ContactMail($details));

        return redirect()->back()->with('success', 'Message sent successfully!');
    }
}
