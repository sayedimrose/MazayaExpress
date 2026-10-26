<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="color-scheme" content="light">
<meta name="supported-color-schemes" content="light">
<title>{{ __('email.subject.reset', ['app' => $appName ?? config('app.name')]) }}</title>
<style>
@media only screen and (max-width:600px){.email-container{width:100%!important}.email-padding{padding:24px 20px!important}.email-header{padding:24px 20px!important}.email-footer{padding:16px 20px!important}.btn-reset{width:100%!important;text-align:center!important;display:block!important}.otp-box{padding:12px 16px!important}.otp-code{font-size:24px!important;letter-spacing:4px!important}}
</style>
</head>
<body style="margin:0;padding:0;background-color:#F4F5F7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background-color:#F4F5F7;padding:40px 16px;">
<tr>
<td align="center">
<table class="email-container" width="560" cellpadding="0" cellspacing="0" role="presentation" style="max-width:560px;width:100%;background-color:#ffffff;border-radius:8px;overflow:hidden;box-shadow:0 1px 4px rgba(0,0,0,0.08);">

{{-- Dark Green Header --}}
<tr>
<td class="email-header" style="background-color:#1B4332;padding:32px 36px;text-align:center;">
<h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:700;letter-spacing:-0.3px;">{{ $appName ?? config('app.name') }}</h1>
<p style="margin:6px 0 0;color:#A8D5BA;font-size:13px;font-weight:400;">{{ __('email.reset.badge') }}</p>
</td>
</tr>

{{-- Body --}}
<tr>
<td class="email-padding" style="padding:36px 36px 28px;">

@if ($name)
<p style="margin:0 0 18px;color:#1B4332;font-size:16px;font-weight:600;">{{ __('email.reset.hello', ['name' => $name]) }}</p>
@else
<p style="margin:0 0 18px;color:#1B4332;font-size:16px;font-weight:600;">{{ __('email.reset.hello_generic') }}</p>
@endif

<p style="margin:0 0 20px;color:#4A5568;font-size:14px;line-height:1.7;">
{{ __('email.reset.body', ['app' => $appName ?? config('app.name')]) }}
</p>

{{-- Reset Button --}}
<table width="100%" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center" style="padding:6px 0 28px;">
<a href="{{ $url }}" target="_blank" rel="noopener" class="btn-reset" style="display:inline-block;background-color:#1B4332;color:#ffffff;font-size:15px;font-weight:600;text-decoration:none;padding:14px 44px;border-radius:6px;letter-spacing:0.3px;">
{{ __('email.reset.button') }}
</a>
</td>
</tr>
</table>

{{-- Fallback Link --}}
<p style="margin:0 0 8px;color:#718096;font-size:13px;line-height:1.5;">
{{ __('email.reset.fallback') }}
</p>
<p style="margin:0 0 28px;font-size:12px;word-break:break-all;">
<a href="{{ $url }}" style="color:#1B4332;text-decoration:underline;">{{ $url }}</a>
</p>

{{-- OTP Box --}}
<table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#F0FFF4;border:1px solid #C6F6D5;border-radius:6px;margin-bottom:28px;">
<tr>
<td class="otp-box" style="padding:16px 20px;">
<p style="margin:0 0 8px;color:#1B4332;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;">{{ __('email.reset.otp_label') }}</p>
<p class="otp-code" style="margin:0;font-size:30px;font-weight:700;color:#1B4332;letter-spacing:8px;font-family:'Courier New',Courier,monospace;">{{ $otp }}</p>
<p style="margin:10px 0 0;color:#4A5568;font-size:12px;line-height:1.4;">{{ __('email.reset.otp_hint') }}</p>
</td>
</tr>
</table>

<hr style="border:none;border-top:1px solid #E2E8F0;margin:0 0 22px;">

{{-- Info Text --}}
<p style="margin:0 0 8px;color:#718096;font-size:13px;line-height:1.5;">
{{ __('email.reset.expiry', ['minutes' => $expire]) }}
</p>
<p style="margin:0 0 8px;color:#718096;font-size:13px;line-height:1.5;">
{{ __('email.reset.ignore') }}
</p>
<p style="margin:0;color:#718096;font-size:13px;line-height:1.5;">
{{ __('email.reset.used') }}
</p>
</td>
</tr>

{{-- Footer --}}
<tr>
<td class="email-footer" style="background:#F7FAFC;padding:20px 36px;text-align:center;border-top:1px solid #E2E8F0;">
<p style="margin:0;color:#A0AEC0;font-size:12px;">{{ __('email.reset.team', ['app' => $appName ?? config('app.name')]) }}</p>
</td>
</tr>

</table>
</td>
</tr>
</table>
</body>
</html>
