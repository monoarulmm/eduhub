@props(['url'])
<tr>
    <td class="header">
        <a href="{{ $url }}" style="display: inline-block;">
            @if (trim($slot) === 'Laravel')
                <img src="{{ asset('www.hanifenglishacademy.com/images/hea.png') }}" class="logo" alt="Hanif English Academy">
            @else
                {!! $slot !!}
            @endif
        </a>
    </td>
</tr>
