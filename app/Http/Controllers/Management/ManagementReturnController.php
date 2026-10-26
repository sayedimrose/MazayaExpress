<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ReturnRequest;
use App\Notifications\ReturnRefundOtp;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ManagementReturnController extends Controller
{
    protected const PER_PAGE = 25;

    public function index(Request $request)
    {
        $status = (string) $request->input('status');
        if ($status && !in_array($status, ReturnRequest::STATUSES, true)) {
            $status = '';
        }

        $returns = ReturnRequest::with('order', 'user')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        return view('management.returns.index', compact('returns', 'status'));
    }

    public function show(int $id)
    {
        $returnRequest = ReturnRequest::with('order.items', 'user')->findOrFail($id);

        return view('management.returns.show', compact('returnRequest'));
    }

    /**
     * Staff action: approve (move to admin confirmation) or reject the return.
     */
    public function process(Request $request, int $id): RedirectResponse
    {
        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== ReturnRequest::STATUS_PENDING_REVIEW) {
            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('info', 'This return request can no longer be processed.');
        }

        $action = (string) $request->input('action');

        if ($action === 'reject') {
            $returnRequest->update([
                'status' => ReturnRequest::STATUS_REJECTED,
                'reject_reason' => (string) $request->input('reject_reason'),
                'processed_by' => Auth::guard('management')->id(),
            ]);

            $this->record('return_rejected', 'Return request #' . $returnRequest->id . ' for order "' . $returnRequest->order?->order_number . '" was rejected.', [
                'return_request_id' => $returnRequest->id,
                'order_id' => $returnRequest->order_id,
            ]);

            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('success', 'Return request rejected.');
        }

        $returnRequest->update([
            'status' => ReturnRequest::STATUS_APPROVED_PENDING_ADMIN,
            'processed_by' => Auth::guard('management')->id(),
        ]);

        if ($returnRequest->order) {
            $returnRequest->order->update(['status_code' => 'returned']);
        }

        $this->record('return_approved', 'Return request #' . $returnRequest->id . ' for order "' . $returnRequest->order?->order_number . '" approved — awaiting admin confirmation.', [
            'return_request_id' => $returnRequest->id,
            'order_id' => $returnRequest->order_id,
            'refund_amount' => (float) $returnRequest->refund_amount,
        ]);

        return redirect()->route('management.returns.show', $returnRequest->id)
            ->with('success', 'Return approved. An administrator must now confirm the refund.');
    }

    /**
     * Admin action: generate + email a one-time confirmation code.
     */
    public function requestOtp(Request $request, int $id): RedirectResponse
    {
        $admin = $this->requireAdmin();

        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== ReturnRequest::STATUS_APPROVED_PENDING_ADMIN) {
            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('info', 'This return is not awaiting admin confirmation.');
        }

        $otp = (string) random_int(100000, 999999);

        $returnRequest->update([
            'otp_code' => Hash::make($otp),
            'otp_expires_at' => now()->addMinutes(10),
        ]);

        $returnRequest->load('order');

        try {
            $admin->notify(new ReturnRefundOtp($otp, $returnRequest));
        } catch (\Throwable $e) {
            Log::error('Return refund OTP email failed', ['error' => $e->getMessage()]);
        }

        $this->record('return_otp_requested', 'Admin "' . $admin->name . '" requested a refund OTP for return #' . $returnRequest->id . '.', [
            'return_request_id' => $returnRequest->id,
        ]);

        return redirect()->route('management.returns.show', $returnRequest->id)
            ->with('otp_sent', 'A confirmation code was sent to ' . $admin->email . '. It expires in 10 minutes.');
    }

    /**
     * Admin action: verify the OTP and execute the refund.
     */
    public function confirmRefund(Request $request, int $id): RedirectResponse
    {
        $admin = $this->requireAdmin();

        $returnRequest = ReturnRequest::findOrFail($id);

        if ($returnRequest->status !== ReturnRequest::STATUS_APPROVED_PENDING_ADMIN) {
            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('info', 'This return is not awaiting admin confirmation.');
        }

        $otp = (string) $request->input('otp');

        if ($otp === '' || !$returnRequest->otp_code || !$returnRequest->otp_expires_at || $returnRequest->otp_expires_at->isPast() || !Hash::check($otp, $returnRequest->otp_code)) {
            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('error', 'Invalid or expired confirmation code. Please request a new one.');
        }

        $result = $this->executeRefund($returnRequest);

        if (!$result['success']) {
            $returnRequest->update(['refund_error' => $result['message']]);

            $this->record('return_refund_failed', 'Refund for return #' . $returnRequest->id . ' failed: ' . $result['message'], [
                'return_request_id' => $returnRequest->id,
            ]);

            return redirect()->route('management.returns.show', $returnRequest->id)
                ->with('error', 'Refund failed: ' . $result['message']);
        }

        $returnRequest->update([
            'status' => ReturnRequest::STATUS_REFUNDED,
            'refund_method' => $result['method'],
            'moyasar_refund_id' => $result['refund_id'] ?? null,
            'refund_error' => null,
            'approved_by' => $admin->id,
            'approved_at' => now(),
            'refunded_at' => now(),
            'otp_code' => null,
            'otp_expires_at' => null,
        ]);

        if ($result['method'] === 'moyasar' && $returnRequest->order) {
            $returnRequest->order->update(['payment_status' => 'refunded']);
        }

        $this->record('return_refunded', 'Refund of ' . number_format((float) $returnRequest->refund_amount, 2) . ' SAR completed for return #' . $returnRequest->id . ' (method: ' . $result['method'] . ').', [
            'return_request_id' => $returnRequest->id,
            'order_id' => $returnRequest->order_id,
            'refund_amount' => (float) $returnRequest->refund_amount,
            'refund_method' => $result['method'],
        ]);

        return redirect()->route('management.returns.show', $returnRequest->id)
            ->with('success', 'Refund completed successfully.');
    }

    /**
     * Execute the actual refund: Moyasar for online card payments, offline otherwise.
     */
    protected function executeRefund(ReturnRequest $returnRequest): array
    {
        $order = $returnRequest->order()->with('items')->first();

        if ($order && Order::isOnlinePayment((string) $order->payment_method) && $order->payment_status === 'paid' && $order->payment_id) {
            $amountHalalas = (int) round((float) $returnRequest->refund_amount * 100);

            try {
                $response = Http::withBasicAuth((string) config('services.moyasar.secret_key'), '')
                    ->acceptJson()
                    ->timeout(30)
                    ->post('https://api.moyasar.com/v1/payments/' . urlencode((string) $order->payment_id) . '/refund', [
                        'amount' => $amountHalalas,
                    ]);

                $data = $response->json() ?? [];

                if ($response->successful() && ($data['status'] ?? null) === 'refunded') {
                    return ['success' => true, 'method' => 'moyasar', 'refund_id' => $data['id'] ?? null];
                }

                return [
                    'success' => false,
                    'method' => 'moyasar',
                    'message' => $data['message'] ?? ('Refund could not be processed (HTTP ' . $response->status() . ').'),
                ];
            } catch (\Throwable $e) {
                Log::error('Moyasar refund failed', ['return_request_id' => $returnRequest->id, 'error' => $e->getMessage()]);

                return ['success' => false, 'method' => 'moyasar', 'message' => $e->getMessage()];
            }
        }

        // Cash on Delivery / not paid online — no card reversal possible.
        return ['success' => true, 'method' => 'offline', 'refund_id' => null];
    }

    protected function requireAdmin()
    {
        $user = Auth::guard('management')->user();
        abort_unless($user && $user->isAdministrator(), 403, 'Only administrators can perform this action.');

        return $user;
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'returns',
            'info',
            $metadata,
        );
    }
}
