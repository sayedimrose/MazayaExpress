<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <title>{{ __('checkout.payment_card') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.3.0/dist/moyasar.css">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 16px; background: #F5F5F4; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; }
        .wrap { max-width: 520px; margin: 0 auto; background: #fff; border: 1px solid #E8E6E1; border-radius: 12px; padding: 20px; }
        .head { font-size: 16px; font-weight: 800; color: #1A1A1A; margin: 0 0 4px; }
        .sub { font-size: 12.5px; color: #6B7280; margin: 0 0 16px; }
        .amt { display: flex; justify-content: space-between; align-items: center; font-size: 14px; color: #1A1A1A; margin: 0 0 16px; padding-bottom: 12px; border-bottom: 1px solid #E8E6E1; }
        .amt strong { color: #1B4332; }
    </style>
</head>
<body>
    <div class="wrap">
        <h1 class="head">{{ __('checkout.payment_card') }}</h1>
        <p class="sub">{{ __('checkout.payment_secure') }}</p>
        <div class="amt">
            <span>{{ $reference }}</span>
            <strong>{{ number_format((float) $payableTotal, 2) }} {{ __('currency.sar') }}</strong>
        </div>
        <div class="mysr-form"></div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/moyasar-payment-form@2.3.0/dist/moyasar.umd.js"></script>
    <script>
        Moyasar.init({
            element: '.mysr-form',
            amount: {{ (int) round(((float) $payableTotal) * 100) }},
            currency: '{{ config('services.moyasar.currency', 'SAR') }}',
            description: 'Order {{ $reference }}',
            publishable_api_key: '{{ config('services.moyasar.publishable_key') }}',
            callback_url: '{{ $callbackUrl }}',
            methods: ['creditcard'],
            supported_networks: ['mada', 'visa', 'mastercard', 'amex', 'unionpay'],
            language: '{{ app()->getLocale() }}',
            metadata: { order_id: '{{ $order->id }}', order_number: '{{ $order->order_number }}' },
        });
    </script>
</body>
</html>
