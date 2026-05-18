

@component('mail::message')
# Contact HEA

**Name:** {{ $details['name'] }}  
**Email:** {{ $details['email'] }}  
**Phone:** {{ $details['phone'] }}  
**Address:** {{ $details['address'] }}
**Department:** {{ $details['dept'] }}
**Subject:** {{ $details['sub'] }}

Thanks,  
Hanif English Academy
@endcomponent
