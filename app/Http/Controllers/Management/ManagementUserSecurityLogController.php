<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Management\ManagementLoginAttempt;
use App\Models\Management\ManagementSecurityEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementUserSecurityLogController extends Controller
{
    protected const PER_PAGE = 25;

    protected const TABS = ['login_attempts', 'security_events'];

    protected const USER_TYPES = ['management'];

    protected const SEVERITIES = ['low', 'medium', 'high', 'critical'];

    public function index(Request $request)
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $paginator = $this->paginate($tab, $filters, 1);
        $totals = $this->totals();

        return view('management.users.security-logs', compact('tab', 'filters', 'paginator', 'totals'));
    }

    public function loadMore(Request $request): JsonResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $page = max(2, (int) $request->integer('page', 2));

        $paginator = $this->paginate($tab, $filters, $page);

        $html = view('management.users.security-logs-rows', [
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
        $rows = $this->mergedRows($tab, $filters, 10000);

        $filename = 'user_security_' . $tab . '_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($tab, $rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, $this->csvHeader($tab));

            foreach ($rows as $row) {
                fputcsv($out, $this->csvRow($tab, $row));
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function resolve(Request $request, string $type, int $id): JsonResponse
    {
        if (!in_array($type, self::USER_TYPES, true)) {
            return response()->json(['success' => false, 'message' => 'Invalid user type.'], 422);
        }

        $event = $this->eventModelFor($type)::findOrFail($id);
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

    public function destroy(Request $request, string $tab, string $type, int $id): RedirectResponse
    {
        if (in_array($tab, self::TABS, true) && in_array($type, self::USER_TYPES, true)) {
            $this->modelFor($tab, $type)::whereKey($id)->delete();
        }

        return redirect()->back()->with('success', 'Log entry deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'required|in:login_attempts,security_events',
            'ids' => 'required|array',
            'ids.*' => 'string',
        ]);

        $count = 0;
        foreach ($validated['ids'] as $key) {
            [$type, $id] = $this->parseComposite($key);
            if ($type && $this->modelFor($validated['tab'], $type)::whereKey($id)->delete()) {
                $count++;
            }
        }

        return redirect()->back()->with('success', "Deleted {$count} log entr" . ($count === 1 ? 'y' : 'ies') . '.');
    }

    public function retention(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'required|in:login_attempts,security_events,all',
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($validated['days']);
        $deleted = 0;

        $tabs = $validated['tab'] === 'all' ? self::TABS : [$validated['tab']];

        foreach ($tabs as $tab) {
            foreach (self::USER_TYPES as $type) {
                $deleted += $this->modelFor($tab, $type)::query()->where('created_at', '<', $cutoff)->delete();
            }
        }

        return redirect()->back()->with('success', "Retention cleanup removed {$deleted} log entr" . ($deleted === 1 ? 'y' : 'ies') . " older than {$validated['days']} days.");
    }

    protected function resolveTab(Request $request): string
    {
        return in_array($request->input('tab'), self::TABS, true) ? $request->input('tab') : 'login_attempts';
    }

    protected function totals(): array
    {
        return [
            'login_attempts' => ManagementLoginAttempt::count(),
            'security_events' => ManagementSecurityEvent::count(),
        ];
    }

    protected function filtersFromRequest(Request $request, string $tab): array
    {
        $status = (string) $request->input('status');
        $severity = (string) $request->input('severity');

        return [
            'tab' => $tab,
            'search' => trim((string) $request->input('search')),
            'status' => $status,
            'severity' => in_array($severity, self::SEVERITIES, true) ? $severity : '',
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function paginate(string $tab, array $filters, int $page): LengthAwarePaginator
    {
        $rows = $this->mergedRows($tab, $filters);

        $total = $rows->count();
        $slice = $rows->slice(($page - 1) * self::PER_PAGE, self::PER_PAGE)->values();

        return new LengthAwarePaginator($slice, $total, self::PER_PAGE, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => request()->query(),
        ]);
    }

    protected function mergedRows(string $tab, array $filters, int $limit = 10000)
    {
        $rows = collect();

        foreach (self::USER_TYPES as $type) {
            $rows = $rows->merge(
                $this->queryFor($tab, $type, $filters)->limit($limit)->get()->map(fn ($row) => $this->normalize($tab, $row, $type))
            );
        }

        return $rows->sortByDesc(fn ($row) => $row->created_at?->timestamp ?? 0)->values();
    }

    protected function queryFor(string $tab, string $type, array $filters)
    {
        $query = $this->modelFor($tab, $type)::query()->with('user');

        if ($filters['search']) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s, $tab) {
                $identifierField = $tab === 'login_attempts' ? 'username' : 'event_type';
                $q->where('ip_address', 'like', "%{$s}%")
                    ->orWhere($identifierField, 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($tab === 'login_attempts' && in_array($filters['status'], ['success', 'failure'], true)) {
            $query->where('status', $filters['status']);
        }

        if ($tab === 'security_events') {
            if ($filters['severity']) {
                $query->where('severity', $filters['severity']);
            }
            if ($filters['status'] === 'open') {
                $query->where('is_resolved', false);
            } elseif ($filters['status'] === 'resolved') {
                $query->where('is_resolved', true);
            }
        }

        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query->latest('created_at');
    }

    protected function modelFor(string $tab, string $type): string
    {
        return $tab === 'login_attempts' ? ManagementLoginAttempt::class : ManagementSecurityEvent::class;
    }

    protected function eventModelFor(string $type): string
    {
        return ManagementSecurityEvent::class;
    }

    protected function normalize(string $tab, $row, string $type)
    {
        $user = $row->user;

        return (object) [
            'id' => $row->id,
            'user_type' => $type,
            'user_name' => $user?->name,
            'user_email' => $user?->email,
            'identifier' => $row->username ?? $row->email ?? null,
            'status' => $row->status ?? null,
            'failure_reason' => $row->failure_reason ?? null,
            'event_type' => $row->event_type ?? null,
            'severity' => $row->severity ?? null,
            'description' => $row->description ?? null,
            'is_resolved' => (bool) ($row->is_resolved ?? false),
            'ip_address' => $row->ip_address,
            'created_at' => $row->created_at,
            'resolved_at' => $row->resolved_at ?? null,
        ];
    }

    protected function parseComposite(string $key): array
    {
        if (!str_contains($key, ':')) {
            return [null, 0];
        }
        [$type, $id] = explode(':', $key, 2);
        return [in_array($type, self::USER_TYPES, true) ? $type : null, (int) $id];
    }

    protected function csvHeader(string $tab): array
    {
        return $tab === 'login_attempts'
            ? ['ID', 'User Type', 'User', 'Login ID', 'Status', 'Failure Reason', 'IP Address', 'Created At']
            : ['ID', 'User Type', 'User', 'Event Type', 'Severity', 'Description', 'Status', 'IP Address', 'Created At'];
    }

    protected function csvRow(string $tab, $row): array
    {
        $user = $row->user_name ? $row->user_name . ' <' . $row->user_email . '>' : '—';
        $userType = 'Management';

        if ($tab === 'login_attempts') {
            return [
                $row->id, $userType, $user, $row->identifier, $row->status,
                $row->failure_reason, $row->ip_address, $row->created_at?->toDateTimeString(),
            ];
        }

        return [
            $row->id, $userType, $user, $row->event_type, $row->severity,
            $row->description, $row->is_resolved ? 'Resolved' : 'Open',
            $row->ip_address, $row->created_at?->toDateTimeString(),
        ];
    }
}
