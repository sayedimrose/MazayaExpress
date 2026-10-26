<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    /**
     * Moyasar redirects the customer browser back here after the card payment
     * (including 3-D Secure). We trust ONLY the payment id from the query string
     * and then verify status / amount / currency server-side with the secret key.
     */
    public function callback(Request $request)
    {
        return $this->handle($request, false);
    }

    /**
     * Mobile (WebView) return - same verification, but renders a small result
     * page inside the app WebView instead of redirecting to the website.
     */
    public function mobileReturn(Request $request)
    {
        return $this->handle($request, true);
    }

    /**
     * Hosted card form opened inside the mobile app WebView (signed URL).
     */
    public function mobilePage(Request $request): View
    {
        $order = Order::findOrFail($request->route('order'));
        $group = $this->orderGroup($order);
        $payableTotal = array_sum(array_map(fn ($o) => (float) $o->total, $group));
        $reference = $this->referenceFor($group);

        return view('payment.mobile', [
            'order' => $order,
            'payableTotal' => $payableTotal,
            'reference' => $reference,
            'callbackUrl' => url('/payment/mobile-return'),
        ]);
    }

    protected function handle(Request $request, bool $mobile)
    {
        $paymentId = (string) $request->query('id', '');
        $payment = $paymentId !== '' ? $this->fetchPayment($paymentId) : null;

        $order = $this->resolveOrder($request, $payment);
        if (!$order) {
            return $this->finish(null, 'failed', 'Order not found', $mobile);
        }

        $group = $this->orderGroup($order);

        // Idempotent: if the primary order is already settled, show the result again.
        if ($order->payment_status === 'paid') {
            return $this->finish($order, 'paid', null, $mobile, $group);
        }

        if (!$this->paymentIsValid($payment, $group)) {
            $error = $this->paymentErrorMessage($payment);
            foreach ($group as $g) {
                $g->markPaymentFailed($error);
            }

            return $this->finish($order, 'failed', $error, $mobile, $group);
        }

        foreach ($group as $g) {
            $g->markPaid($paymentId);
            $g->gateway_payload = json_encode($payment['source'] ?? []);
            $g->save();
        }

        // Let the customer know straight away that their card payment went through.
        foreach ($group as $g) {
            \App\Support\PushNotifier::sendOrderStatus(
                $g->user_id ? (int) $g->user_id : null,
                (string) $g->order_number,
                \App\Models\OrderStatus::labelFor((string) $g->status_code),
                'Payment received — your order ' . $g->order_number . ' is confirmed.',
                (string) $g->status_code,
                (int) $g->id
            );
        }

        $this->clearCartFor($order, $mobile);

        return $this->finish($order, 'paid', null, $mobile, $group);
    }

    protected function finish(?Order $order, string $state, ?string $reason, bool $mobile, array $group = [])
    {
        if ($mobile) {
            return view('payment.mobile-result', [
                'order' => $order,
                'state' => $state,
                'reason' => $reason,
            ]);
        }

        if (!$order) {
            return redirect(locale_url('checkout'))->with('payment_error', __('checkout.payment_session_lost'));
        }

        return $this->backToCheckout($order, $state, $reason, $group);
    }

    /** Empty the cart that belongs to this order (web session cart or mobile account cart). */
    protected function clearCartFor(Order $order, bool $mobile): void
    {
        if ($mobile) {
            if ($order->user_id) {
                CartItem::where('user_id', $order->user_id)->delete();
            }

            return;
        }

        cartClear();
    }

    protected function orderGroup(Order $order): array
    {
        if ($order->split_group) {
            return Order::where('split_group', $order->split_group)->orderBy('id')->get()->all();
        }

        return [$order];
    }

    protected function fetchPayment(string $paymentId): ?array
    {
        try {
            $response = Http::withBasicAuth((string) config('services.moyasar.secret_key'), '')
                ->acceptJson()
                ->timeout(30)
                ->get('https://api.moyasar.com/v1/payments/' . urlencode($paymentId));

            return $response->successful() ? $response->json() : null;
        } catch (\Throwable $e) {
            Log::error('Moyasar payment fetch failed', ['payment_id' => $paymentId, 'error' => $e->getMessage()]);

            return null;
        }
    }

    protected function resolveOrder(Request $request, ?array $payment): ?Order
    {
        $metaOrderId = $payment['metadata']['order_id'] ?? null;
        if ($metaOrderId && ($order = Order::find($metaOrderId))) {
            return $order;
        }

        $sessionOrderId = $request->session()->pull('moyasar_order_id');

        return $sessionOrderId ? Order::find($sessionOrderId) : null;
    }

    protected function paymentIsValid(?array $payment, array $group): bool
    {
        if (!is_array($payment)) {
            return false;
        }

        $expectedHalalas = (int) round(array_sum(array_map(fn ($o) => (float) $o->total, $group)) * 100);
        $currency = strtoupper((string) config('services.moyasar.currency', 'SAR'));

        return ($payment['status'] ?? null) === 'paid'
            && (int) ($payment['amount'] ?? 0) === $expectedHalalas
            && strtoupper((string) ($payment['currency'] ?? '')) === $currency;
    }

    protected function paymentErrorMessage(?array $payment): ?string
    {
        if (!is_array($payment)) {
            return 'Payment could not be verified.';
        }

        if (($payment['status'] ?? null) === 'paid') {
            return 'The payment amount does not match the order total.';
        }

        return $payment['source']['message']
            ?? $payment['message']
            ?? ('Payment status: ' . ($payment['status'] ?? 'unknown'));
    }

    protected function backToCheckout(Order $order, string $state, ?string $reason = null, array $group = [])
    {
        $reference = !empty($group) ? $this->referenceFor($group) : $order->order_number;

        if ($state === 'paid') {
            return redirect(locale_url('checkout') . '?paid_order=' . urlencode($reference));
        }

        $query = '?failed_order=' . urlencode($reference);
        if ($reason) {
            $query .= '&reason=' . urlencode(mb_substr($reason, 0, 120));
        }

        return redirect(locale_url('checkout') . $query);
    }

    protected function referenceFor(array $group): string
    {
        return implode(' + ', array_map(fn ($o) => $o->order_number, $group));
    }
}
