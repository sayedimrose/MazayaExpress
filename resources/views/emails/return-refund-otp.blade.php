<!DOCTYPE html>
<html lang="en" dir="ltr">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Refund Confirmation OTP</title></head>
<body style="margin:0;padding:0;background:#F4F5F7;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,sans-serif;">
<table width="100%" cellpadding="0" cellspacing="0"><tr><td align="center" style="padding:40px 16px;">
<table width="520" cellpadding="0" cellspacing="0" style="max-width:100%;">
<tr><td style="background:#1B4332;border-radius:12px 12px 0 0;padding:32px 40px;text-align:center;">
<h1 style="margin:0;color:#FFFFFF;font-size:20px;font-weight:700;">{{ $appName }}</h1>
<p style="margin:8px 0 0;color:#A8C5B0;font-size:13px;">Management Panel · Refund Authorization</p>
</td></tr>
<tr><td style="background:#FFFFFF;border-radius:0 0 12px 12px;padding:40px;">
<p style="margin:0 0 6px;color:#1A1A1A;font-size:14px;font-weight:600;">Hello {{ $name }},</p>
<p style="margin:0 0 24px;color:#6B7280;font-size:13px;line-height:1.6;">
You are about to confirm a refund of <strong>{{ $refundAmount }} SAR</strong> for order <strong>{{ $orderNumber }}</strong>.
Use the one-time code below to complete the refund.
</p>
<div style="background:#F9FAFB;border:1px solid #E8E6E1;border-radius:8px;padding:24px;text-align:center;margin-bottom:24px;">
<div style="font-size:32px;font-weight:700;letter-spacing:8px;color:#1B4332;font-family:monospace;">{{ $otp }}</div>
</div>
<p style="margin:0 0 6px;color:#6B7280;font-size:12px;line-height:1.5;">This code expires in 10 minutes. If you did not request this, please contact your administrator immediately.</p>
</td></tr>
<tr><td style="padding:16px 40px 0;text-align:center;">
<p style="margin:0;color:#A5ADBA;font-size:11px;">&copy; {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
</td></tr>
</table>
</td></tr></table>
</body>
</html>
