<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $state === 'paid' ? __('checkout.payment_success_title') : __('checkout.payment_failed_title') }}</title>
    <style>
        body { margin: 0; padding: 24px; background: #F5F5F4; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; display: flex; min-height: 88vh; align-items: center; justify-content: center; }
        .card { max-width: 420px; width: 100%; background: #fff; border: 1px solid #E8E6E1; border-radius: 14px; padding: 28px 20px; text-align: center; }
        .icon { width: 64px; height: 64px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 14px; font-size: 30px; font-weight: 700; }
        .ok { background: #D4EDDA; color: #1B4332; }
        .bad { background: #FEE2E2; color: #B91C1C; }
        h1 { font-size: 17px; margin: 0 0 8px; color: #1A1A1A; }
        p { font-size: 13px; color: #6B7280; margin: 0; line-height: 1.6; }
        .ref { font-size: 12px; color: #9CA3AF; margin-top: 10px; }
    </style>
</head>
<body>
    <div class="card">
        @if ($state === 'paid')
            <div class="icon ok">&#10003;</div>
            <h1>{{ __('checkout.payment_success_title') }}</h1>
            <p>{{ __('checkout.payment_success_desc') }}</p>
            @if ($order)
                <p class="ref">{{ $order->order_number }}</p>
            @endif
        @else
            <div class="icon bad">&#10005;</div>
            <h1>{{ __('checkout.payment_failed_title') }}</h1>
            @if ($reason)
                <p>{{ $reason }}</p>
            @endif
            <p style="margin-top:6px">{{ __('checkout.payment_failed_desc') }}</p>
        @endif
    </div>
    <script>
        // Let the app know the flow finished so it can close the WebView.
        setTimeout(function () { window.paymentFinished = true; }, 300);
    </script>
</body>
</html>
