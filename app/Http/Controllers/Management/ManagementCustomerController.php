<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\System\User;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementCustomerController extends Controller
{
    protected const PER_PAGE = 25;

    protected const STATUSES = ['active', 'inactive', 'suspended', 'banned'];

    protected const VERIFIED_FILTERS = ['email', 'phone', 'both'];

    public function index(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $customers = $this->customersQuery($filters)
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $statusCounts = User::query()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();
        $totalCustomers = User::count();

        return view('management.customers.index', compact('customers', 'filters', 'statusCounts', 'totalCustomers'));
    }

    public function loadRows(Request $request)
    {
        $filters = $this->filtersFromRequest($request);
        $page = max(1, (int) $request->input('page', 1));

        $customers = $this->customersQuery($filters)
            ->paginate(self::PER_PAGE, ['*'], 'page', $page);

        $html = view('management.customers.rows', ['customers' => $customers])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $customers->hasMorePages(),
            'nextPage' => $customers->currentPage() + 1,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filtersFromRequest($request);
        $customers = $this->customersQuery($filters)->limit(10000)->get();

        $filename = 'customers_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($customers) {
            $out = fopen('php://output', 'w');
            fputcsv($out, [
                'ID', 'Name', 'Username', 'Email', 'Phone', 'Type', 'Status',
                'Email Verified At', 'Phone Verified At', 'Last Login At', 'Last Login IP', 'Joined At',
            ]);

            foreach ($customers as $customer) {
                fputcsv($out, [
                    $customer->id,
                    $customer->name,
                    $customer->username,
                    $customer->email,
                    $customer->phone,
                    $customer->type,
                    $customer->status,
                    $customer->email_verified_at?->toDateTimeString(),
                    $customer->phone_verified_at?->toDateTimeString(),
                    $customer->last_login_at?->toDateTimeString(),
                    $customer->last_login_ip,
                    $customer->created_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    protected function filtersFromRequest(Request $request): array
    {
        $status = (string) $request->input('status');
        if (!in_array($status, self::STATUSES, true)) {
            $status = '';
        }

        $verified = (string) $request->input('verified');
        if (!in_array($verified, self::VERIFIED_FILTERS, true)) {
            $verified = '';
        }

        return [
            'search' => trim((string) $request->input('search')),
            'status' => $status,
            'verified' => $verified,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function customersQuery(array $filters)
    {
        $query = User::query();

        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }

        if ($filters['verified'] === 'email') {
            $query->whereNotNull('email_verified_at');
        } elseif ($filters['verified'] === 'phone') {
            $query->whereNotNull('phone_verified_at');
        } elseif ($filters['verified'] === 'both') {
            $query->whereNotNull('email_verified_at')->whereNotNull('phone_verified_at');
        }

        if ($filters['search']) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                    ->orWhere('username', 'like', "%{$s}%")
                    ->orWhere('email', 'like', "%{$s}%")
                    ->orWhere('phone', 'like', "%{$s}%");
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
