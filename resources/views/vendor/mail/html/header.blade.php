@props(['url', 'mailMessage' => null])
@php
    $logo = config('clinic.logo');
    $logoPath = public_path($logo);
    $logoUrl = $mailMessage instanceof \Illuminate\Mail\Message && is_readable($logoPath)
        ? $mailMessage->embed($logoPath)
        : rtrim(config('app.url'), '/') . '/' . ltrim($logo, '/');
@endphp
<tr>
<td class="header" style="padding: 25px 0; text-align: center;">
    <a href="{{ $url }}" style="display:inline-block;text-decoration:none;">
        <img src="{{ $logoUrl }}" alt="Clinic logo" width="64" style="display:block;width:64px;height:auto;margin:0 auto 8px;">
        <span style="display:block;font-size:16px;font-weight:bold;color:#3c1e5e;">{{ config('clinic.name') }}</span>
    </a>
</td>
</tr>
