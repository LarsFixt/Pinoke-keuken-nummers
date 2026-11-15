@props(['url'])
<tr>
<td class="header">
<a href="{{ $url }}" style="display: inline-block;">
<img src="{{ asset('assets/mail/pinoke-logo.png') }}" class="logo" width="64" height="64" alt="Pinoké">
<span class="header-name">{{ $slot }}</span>
</a>
</td>
</tr>
