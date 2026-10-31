<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\System\CustomerNotification;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementCustomerNotificationController extends Controller
{
    protected const PER_PAGE = 25;

    protected const CHANNELS = [
        'email' => 'Email',
        'sms' => 'SMS',
        'whatsapp' => 'WhatsApp',
        'push' => 'Push',
        'browser' => 'Browser',
        'in_app' => 'In-App',
    ];

    protected const STATUSES = ['queued', 'sent', 'failed', 'skipped'];

    protected const TYPE_LABELS = [
        'password_reset' => 'Password Reset',
        'two_factor_otp' => '2FA OTP',
        'email_verification' => 'Email Verification',
        'order_update' => 'Order Update',
        'marketing' => 'Marketing',
    ];

    public function index(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $notifications = $this->notificationsQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $channelCounts = CustomerNotification::query()
            ->selectRaw('channel, COUNT(*) AS total')
            ->groupBy('channel')
            ->pluck('total', 'channel')
            ->all();
        $totalNotifications = CustomerNotification::count();
        $channelLabels = self::CHANNELS;
        $typeLabels = $this->typeLabels();
        $statusLabels = array_combine(self::STATUSES, array_map('ucfirst', self::STATUSES));

        return view('management.customers.notifications.index', compact(
            'notifications', 'filters', 'channelCounts', 'totalNotifications',
            'channelLabels', 'typeLabels', 'statusLabels',
        ));
    }

    public function loadRows(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $page = max(1, (int) $request->input('page', 1));

        $notifications = $this->notificationsQuery($filters)
            ->paginate(self::PER_PAGE, ['*'], 'page', $page);

        $html = view('management.customers.notifications-rows', [
            'notifications' => $notifications,
            'channelLabels' => self::CHANNELS,
            'typeLabels' => $this->typeLabels(),
        ])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $notifications->hasMorePages(),
            'nextPage' => $notifications->currentPage() + 1,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filtersFromRequest($request);
        $notifications = $this->notificationsQuery($filters)->limit(10000)->get();

        $filename = 'customer_notifications_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($notifications) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'ID', 'Customer', 'Email', 'Type', 'Channel', 'Title', 'Message',
                'Status', 'Metadata', 'Sent At', 'Read At',
            ]);

            foreach ($notifications as $notification) {
                $customer = $notification->user;

                fputcsv($out, [
                    $notification->id,
                    $customer?->name ?? $notification->metadata['customer_name'] ?? 'Guest',
                    $customer?->email ?? $notification->metadata['email'] ?? '',
                    $notification->type,
                    $notification->channel,
                    $notification->title,
                    $notification->message,
                    $notification->status,
                    json_encode($notification->metadata ?? []),
                    $notification->sent_at?->toDateTimeString(),
                    $notification->read_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function typeLabels(): array
    {
        return CustomerNotification::query()
            ->select('type')
            ->distinct()
            ->orderBy('type')
            ->pluck('type')
            ->mapWithKeys(fn ($type) => [$type => self::TYPE_LABELS[$type] ?? ucwords(str_replace('_', ' ', $type))])
            ->all();
    }

    protected function filtersFromRequest(Request $request): array
    {
        $channel = (string) $request->input('channel');
        if (!array_key_exists($channel, self::CHANNELS)) {
            $channel = '';
        }

        $status = (string) $request->input('status');
        if (!in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        $type = (string) $request->input('type');

        return [
            'search' => trim((string) $request->input('search')),
            'channel' => $channel,
            'type' => $type,
            'status' => $status,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function notificationsQuery(array $filters)
    {
        $query = CustomerNotification::query()->with('user');

        if ($filters['channel']) {
            $query->where('channel', $filters['channel']);
        }
        if ($filters['type']) {
            $query->where('type', $filters['type']);
        }
        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['search']) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('title', 'like', "%{$s}%")
                    ->orWhere('message', 'like', "%{$s}%")
                    ->orWhere('channel', 'like', "%{$s}%")
                    ->orWhere('type', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query->latest('created_at');
    }
}
