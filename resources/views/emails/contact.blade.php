{{-- <x-mail::message>
# Introduction

The body of your message.

<x-mail::button :url="''">
Button Text
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message> --}}

@component('mail::message')
# New Contact Message

**Name:** {{ $details['name'] }}  
**Email:** {{ $details['email'] }}  
**Phone:** {{ $details['phone'] }}  
**subject:** {{ $details['subject'] }}

**Message:**  
{{ $details['msg'] }}

Thanks,  
Hanif English Academy
 
@endcomponent
