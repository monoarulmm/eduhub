<x-mail::message style="font-family: Arial, sans-serif; color: #333;">

{{-- Company Logo --}}
<p style="text-align: center; margin-bottom: 10px;">
    <img src="{{ url($page->logo) }}" alt="{{ $page->name }}" style="max-width: 150px;">
</p>

{{-- Company Name --}}
<h2 style="text-align: center; font-size: 18px; font-weight: bold; margin-bottom: 20px;">
   Hanif English Academy
</h2>

{{-- Greeting --}}
@if (!empty($greeting))
<h1 style="font-size: 20px; font-weight: bold;">{{ $greeting }}</h1>
@else
<h1 style="font-size: 20px; font-weight: bold;">Hello!</h1>
@endif

{{-- Intro Lines --}}
@foreach ($introLines as $line)
<p style="font-size: 16px; line-height: 1.5;">{{ $line }}</p>
@endforeach

{{-- Action Button --}}
@isset($actionText)
<?php
    $color = match ($level) {
        'success' => 'green',
        'error' => 'red',
        default => 'blue',
    };
?>
<x-mail::button :url="$actionUrl" :color="$color" style="padding: 10px 20px; font-size: 16px; border-radius: 6px; text-decoration: none;">
{{ $actionText }}
</x-mail::button>
@endisset

{{-- Outro Lines --}}
@foreach ($outroLines as $line)
<p style="font-size: 16px; line-height: 1.5;">{{ $line }}</p>
@endforeach

{{-- Salutation --}}
@if (!empty($salutation))
<p>{{ $salutation }}</p>
@else
<p>Regards,</p>
@endif

{{-- Subcopy --}}
@isset($actionText)
<x-slot:subcopy>
<p style="font-size: 14px; color: #666;">
If you're having trouble clicking the "{{ $actionText }}" button, copy and paste the URL below into your web browser: <br>
<a href="{{ $actionUrl }}" style="word-break: break-all; color: #3869D4;">{{ $displayableActionUrl }}</a>
</p>
</x-slot:subcopy>
@endisset

</x-mail::message>
