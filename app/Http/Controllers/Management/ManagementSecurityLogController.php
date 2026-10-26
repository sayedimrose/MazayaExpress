<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\System\AuditLog;
use App\Models\System\LoginAttempt;
use App\Models\System\SecurityEvent;
use App\Models\System\UserDevice;
use App\Models\System\UserSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementSecurityLogController extends Controller
{
    protected array $tabs = ['security_events', 'login_attempts', 'account_changes', 'sessions', 'devices'];

    protected const PER_PAGE = 25;

    public function index(Request $request)
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $paginator = $this->paginatorForTab($tab, $filters, 1);
        $totals = $this->totals();

        return view('management.customers.security-logs', compact('tab', 'filters', 'paginator', 'totals'));
    }

    public function loadMore(Request $request): JsonResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $page = max(2, (int) $request->integer('page', 2));

        $paginator = $this->paginatorForTab($tab, $filters, $page);

        $html = view('management.customers.security-logs-rows', [
            'rows' => $paginator->items(),
            'tab' => $tab,
        ])->render();

        return response()->json([
            'html' => $html,
            'hasMore' => $paginator->hasMorePages(),
            'nextPage' => $page + 1,
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);

        $rows = match ($tab) {
            'login_attempts' => $this->loginAttemptsQuery($filters)->limit(10000)->get(),
            'account_changes' => $this->accountChangesQuery($filters)->limit(10000)->get(),
            'sessions' => $this->sessionsQuery($filters)->limit(10000)->get(),
            'devices' => $this->devicesQuery($filters)->limit(10000)->get(),
            default => $this->securityEventsQuery($filters)->limit(10000)->get(),
        };

        $filename = 'security_' . $tab . '_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($tab, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $this->csvHeader($tab));

            foreach ($rows as $row) {
                fputcsv($out, $this->csvRow($tab, $row));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function resolve(Request $request, int $id): JsonResponse
    {
        $event = SecurityEvent::findOrFail($id);

        $resolver = $request->user('management');
        $metadata = $event->metadata ?? [];
        $metadata['resolved_by_username'] = $resolver?->username;
        $metadata['resolved_by_name'] = $resolver?->name;

        $event->update([
            'is_resolved' => true,
            'resolved_at' => now(),
            'metadata' => $metadata,
        ]);

        return response()->json(['success' => true, 'message' => 'Event marked as resolved.']);
    }

    public function destroy(Request $request, string $tab, int $id): RedirectResponse
    {
        $this->deleteRow($tab, $id);

        return redirect()->back()->with('success', 'Log entry deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'required|in:security_events,login_attempts,account_changes,sessions,devices',
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $count = 0;
        foreach ($validated['ids'] as $id) {
            if ($this->deleteRow($validated['tab'], (int) $id)) {
                $count++;
            }
        }

        return redirect()->back()->with('success', "Deleted {$count} log entr" . ($count === 1 ? 'y' : 'ies') . '.');
    }

    public function retention(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'required|in:security_events,login_attempts,account_changes,sessions,devices,all',
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($validated['days']);
        $deleted = 0;

        if ($validated['tab'] === 'all') {
            $deleted += SecurityEvent::query()->where('created_at', '<', $cutoff)->delete();
            $deleted += LoginAttempt::query()->where('created_at', '<', $cutoff)->delete();
            $deleted += AuditLog::query()->where('created_at', '<', $cutoff)->delete();
            $deleted += UserSession::query()->where('login_at', '<', $cutoff)->delete();
            $deleted += UserDevice::query()->where('last_used_at', '<', $cutoff)->delete();
        } else {
            $deleted += match ($validated['tab']) {
                'security_events' => SecurityEvent::query()->where('created_at', '<', $cutoff)->delete(),
                'login_attempts' => LoginAttempt::query()->where('created_at', '<', $cutoff)->delete(),
                'account_changes' => AuditLog::query()->where('created_at', '<', $cutoff)->delete(),
                'sessions' => UserSession::query()->where('login_at', '<', $cutoff)->delete(),
                'devices' => UserDevice::query()->where('last_used_at', '<', $cutoff)->delete(),
                default => 0,
            };
        }

        return redirect()->back()->with('success', "Retention cleanup removed {$deleted} log entr" . ($deleted === 1 ? 'y' : 'ies') . " older than {$validated['days']} days.");
    }

    protected function resolveTab(Request $request): string
    {
        return in_array($request->input('tab'), $this->tabs, true) ? $request->input('tab') : 'security_events';
    }

    protected function filtersFromRequest(Request $request, string $tab): array
    {
        return [
            'tab' => $tab,
            'search' => trim((string) $request->input('search')),
            'severity' => $request->input('severity'),
            'status' => $request->input('status'),
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function paginatorForTab(string $tab, array $filters, int $page)
    {
        $query = match ($tab) {
            'login_attempts' => $this->loginAttemptsQuery($filters),
            'account_changes' => $this->accountChangesQuery($filters),
            'sessions' => $this->sessionsQuery($filters),
            'devices' => $this->devicesQuery($filters),
            default => $this->securityEventsQuery($filters),
        };

        return $query->paginate(self::PER_PAGE, ['*'], 'page', $page);
    }

    protected function totals(): array
    {
        return [
            'security_events' => SecurityEvent::count(),
            'login_attempts' => LoginAttempt::count(),
            'account_changes' => AuditLog::count(),
            'sessions' => UserSession::count(),
            'devices' => UserDevice::count(),
        ];
    }

    protected function applySearch($query, string $search, array $fields): void
    {
        $query->where(function ($q) use ($search, $fields) {
            foreach ($fields as $field) {
                if (str_starts_with($field, 'user.')) {
                    $q->orWhereHas('user', fn ($u) => $u->where(substr($field, 5), 'like', "%{$search}%"));
                } else {
                    $q->orWhere($field, 'like', "%{$search}%");
                }
            }
        });
    }

    protected function applyDateRange($query, ?string $from, ?string $to, string $column): void
    {
        if ($from) {
            $query->whereDate($column, '>=', $from);
        }
        if ($to) {
            $query->whereDate($column, '<=', $to);
        }
    }

    protected function loginAttemptsQuery(array $filters)
    {
        $query = LoginAttempt::query()->with('user');

        if ($filters['search']) {
            $this->applySearch($query, $filters['search'], ['email', 'ip_address', 'failure_reason']);
        }
        if ($filters['status']) {
            $query->where('status', $filters['status']);
        }
        $this->applyDateRange($query, $filters['from'], $filters['to'], 'created_at');

        return $query->latest('created_at');
    }

    protected function securityEventsQuery(array $filters)
    {
        $query = SecurityEvent::query()->with(['user', 'resolver']);

        if ($filters['search']) {
            $this->applySearch($query, $filters['search'], ['description', 'event_type', 'ip_address', 'user.name']);
        }
        if ($filters['severity']) {
            $query->where('severity', $filters['severity']);
        }
        if ($filters['status'] === 'open') {
            $query->where('is_resolved', false);
        } elseif ($filters['status'] === 'resolved') {
            $query->where('is_resolved', true);
        }
        $this->applyDateRange($query, $filters['from'], $filters['to'], 'created_at');

        return $query->latest('created_at');
    }

    protected function accountChangesQuery(array $filters)
    {
        $query = AuditLog::query()->with('user');

        if ($filters['search']) {
            $this->applySearch($query, $filters['search'], ['table_name', 'field_name', 'change_summary', 'ip_address', 'user.name']);
        }
        $this->applyDateRange($query, $filters['from'], $filters['to'], 'created_at');

        return $query->latest('created_at');
    }

    protected function sessionsQuery(array $filters)
    {
        $query = UserSession::query()->with(['user', 'device']);

        if ($filters['search']) {
            $this->applySearch($query, $filters['search'], ['ip_address', 'user.name']);
        }
        $this->applyDateRange($query, $filters['from'], $filters['to'], 'login_at');

        return $query->latest('login_at');
    }

    protected function devicesQuery(array $filters)
    {
        $query = UserDevice::query()->with('user');

        if ($filters['search']) {
            $this->applySearch($query, $filters['search'], ['device_name', 'ip_address', 'browser', 'user.name']);
        }
        $this->applyDateRange($query, $filters['from'], $filters['to'], 'last_used_at');

        return $query->latest('last_used_at');
    }

    protected function deleteRow(string $tab, int $id): bool
    {
        return match ($tab) {
            'login_attempts' => (bool) LoginAttempt::whereKey($id)->delete(),
            'account_changes' => (bool) AuditLog::whereKey($id)->delete(),
            'sessions' => (bool) UserSession::whereKey($id)->delete(),
            'devices' => (bool) UserDevice::whereKey($id)->delete(),
            default => (bool) SecurityEvent::whereKey($id)->delete(),
        };
    }

    protected function csvHeader(string $tab): array
    {
        return match ($tab) {
            'login_attempts' => ['ID', 'Customer', 'Email', 'Type', 'Status', 'Failure Reason', 'IP Address', 'Created At'],
            'account_changes' => ['ID', 'Customer', 'Event', 'Table', 'Field', 'Old Value', 'New Value', 'Summary', 'IP Address', 'Created At'],
            'sessions' => ['ID', 'Customer', 'Device', 'IP Address', 'Active', 'Login At', 'Last Activity', 'Logout At'],
            'devices' => ['ID', 'Customer', 'Device', 'Type', 'OS', 'Browser', 'IP Address', 'Trusted', 'Last Used'],
            default => ['ID', 'Customer', 'Event Type', 'Severity', 'Description', 'Status', 'IP Address', 'Created At'],
        };
    }

    protected function csvRow(string $tab, $row): array
    {
        $customer = $row->user ? ($row->user->name . ' <' . $row->user->email . '>') : ($row->email ?? '');

        return match ($tab) {
            'login_attempts' => [
                $row->id, $customer, $row->email, $row->attempt_type,
                $row->status, $row->failure_reason, $row->ip_address,
                $row->created_at?->toDateTimeString(),
            ],
            'account_changes' => [
                $row->id, $customer, $row->event_type, $row->table_name,
                $row->field_name, $row->old_value, $row->new_value,
                $row->change_summary, $row->ip_address, $row->created_at?->toDateTimeString(),
            ],
            'sessions' => [
                $row->id, $customer, $row->device?->device_name ?? '',
                $row->ip_address, $row->is_active ? 'Yes' : 'No',
                $row->login_at?->toDateTimeString(), $row->last_activity_at?->toDateTimeString(),
                $row->logout_at?->toDateTimeString(),
            ],
            'devices' => [
                $row->id, $customer, $row->device_name, $row->device_type,
                $row->device_os, $row->browser, $row->ip_address,
                $row->is_trusted ? 'Yes' : 'No', $row->last_used_at?->toDateTimeString(),
            ],
            default => [
                $row->id, $customer, $row->event_type, $row->severity,
                $row->description, $row->is_resolved ? 'Resolved' : 'Open',
                $row->ip_address, $row->created_at?->toDateTimeString(),
            ],
        };
    }
}
