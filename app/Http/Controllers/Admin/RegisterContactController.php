<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegisterContact;

class RegisterContactController extends Controller
{
    public function sendEmailadmission(Request $request)
    {
        // Debug করার জন্য সাময়িক
        // dd($request->all());

       $details = [
            'name'    => $request->name,
            'email'   => $request->email,
            'phone'   => $request->phone,
            'address' => $request->address,
            'sub'     => $request->sub,
            'msg'     => $request->msg,
            'dept'     => $request->dept,
        ];

        // Corrected: added missing closing parenthesis
        Mail::to('monoartasik.cse@gmail.com')->send(new RegisterContact($details));

        return redirect()->back()->with('success', 'Register successfully!');
    }
}
