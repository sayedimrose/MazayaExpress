<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Management\ManagementActivityLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagementUserActivityController extends Controller
{
    protected const PER_PAGE = 25;

    protected const LOG_TYPES = ['info', 'warning', 'error', 'debug'];

    protected const USER_TYPES = ['management'];

    public function index(Request $request)
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $paginator = $this->paginate($tab === 'all' ? null : $tab, $filters, 1);
        $tabMeta = $this->tabMeta();

        return view('management.users.activities', compact('tab', 'filters', 'paginator', 'tabMeta'));
    }

    public function loadMore(Request $request): JsonResponse
    {
        $tab = $this->resolveTab($request);
        $filters = $this->filtersFromRequest($request, $tab);
        $page = max(2, (int) $request->integer('page', 2));

        $paginator = $this->paginate($tab === 'all' ? null : $tab, $filters, $page);

        $html = view('management.users.activities-rows', [
            'rows' => $paginator->items(),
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
        $type = $tab === 'all' ? null : $tab;

        $rows = $type
            ? $this->activitiesQuery($type, $filters)->limit(10000)->get()->map(fn ($row) => $this->normalize($row, $type))
            : $this->mergedRows($filters, 10000);

        $filename = 'user_activities_' . ($tab === 'all' ? 'all' : $tab) . '_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'User Type', 'User', 'Action', 'Module', 'Type', 'Description', 'Reference', 'IP Address', 'Created At']);

            foreach ($rows as $row) {
                $user = $row->user_name
                    ? $row->user_name . ' <' . $row->user_email . '>'
                    : '—';
                $reference = $row->reference_id
                    ? ($row->reference_type ? class_basename($row->reference_type) . ':' . $row->reference_id : $row->reference_id)
                    : '';

                fputcsv($out, [
                    $row->id,
                    'Management',
                    $user,
                    $row->action,
                    $row->module,
                    $row->log_type,
                    $row->description,
                    $reference,
                    $row->ip_address,
                    $row->created_at?->toDateTimeString(),
                ]);
            }

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function destroy(Request $request, string $type, int $id): RedirectResponse
    {
        if (in_array($type, self::USER_TYPES, true)) {
            $this->modelFor($type)::whereKey($id)->delete();
        }

        return redirect()->back()->with('success', 'Activity log entry deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'string',
        ]);

        $count = 0;
        foreach ($validated['ids'] as $key) {
            [$type, $id] = $this->parseComposite($key);
            if ($type && $this->modelFor($type)::whereKey($id)->delete()) {
                $count++;
            }
        }

        return redirect()->back()->with('success', "Deleted {$count} activity entr" . ($count === 1 ? 'y' : 'ies') . '.');
    }

    public function retention(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tab' => 'nullable|string|max:100',
            'days' => 'required|integer|min:1|max:3650',
        ]);

        $cutoff = now()->subDays($validated['days']);
        $deleted = 0;

        foreach (self::USER_TYPES as $type) {
            if (in_array($validated['tab'] ?? 'all', ['all', $type], true)) {
                $deleted += $this->modelFor($type)::query()->where('created_at', '<', $cutoff)->delete();
            }
        }

        return redirect()->back()->with('success', "Retention cleanup removed {$deleted} activity entr" . ($deleted === 1 ? 'y' : 'ies') . " older than {$validated['days']} days.");
    }

    protected function resolveTab(Request $request): string
    {
        return in_array($request->input('tab'), self::USER_TYPES, true) ? $request->input('tab') : 'all';
    }

    protected function tabMeta(): array
    {
        return [
            'all' => ['label' => 'All Staff', 'total' => ManagementActivityLog::count()],
            'management' => ['label' => 'Management', 'total' => ManagementActivityLog::count()],
        ];
    }

    protected function filtersFromRequest(Request $request, string $tab): array
    {
        $logType = $request->input('log_type');
        if (!in_array($logType, self::LOG_TYPES, true)) {
            $logType = '';
        }

        return [
            'tab' => $tab,
            'search' => trim((string) $request->input('search')),
            'log_type' => $logType,
            'from' => $request->input('from'),
            'to' => $request->input('to'),
        ];
    }

    protected function paginate(?string $type, array $filters, int $page): LengthAwarePaginator
    {
        $rows = $type
            ? $this->activitiesQuery($type, $filters)->limit(10000)->get()->map(fn ($row) => $this->normalize($row, $type))
            : $this->mergedRows($filters);

        $total = $rows->count();
        $slice = $rows->slice(($page - 1) * self::PER_PAGE, self::PER_PAGE)->values();

        return new LengthAwarePaginator($slice, $total, self::PER_PAGE, $page, [
            'path' => LengthAwarePaginator::resolveCurrentPath(),
            'query' => request()->query(),
        ]);
    }

    protected function mergedRows(array $filters, int $limit = 10000)
    {
        $rows = collect();

        foreach (self::USER_TYPES as $type) {
            $rows = $rows->merge(
                $this->activitiesQuery($type, $filters)->limit($limit)->get()->map(fn ($row) => $this->normalize($row, $type))
            );
        }

        return $rows->sortByDesc(fn ($row) => $row->created_at?->timestamp ?? 0)->values();
    }

    protected function activitiesQuery(string $type, array $filters)
    {
        $model = $this->modelFor($type);
        $query = $model::query()->with('user');

        if ($filters['search']) {
            $s = $filters['search'];
            $query->where(function ($q) use ($s) {
                $q->where('action', 'like', "%{$s}%")
                    ->orWhere('description', 'like', "%{$s}%")
                    ->orWhere('module', 'like', "%{$s}%")
                    ->orWhere('ip_address', 'like', "%{$s}%")
                    ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%"));
            });
        }

        if ($filters['log_type']) {
            $query->where('log_type', $filters['log_type']);
        }

        if ($filters['from']) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        if ($filters['to']) {
            $query->whereDate('created_at', '<=', $filters['to']);
        }

        return $query->latest('created_at');
    }

    protected function modelFor(string $type): string
    {
        return ManagementActivityLog::class;
    }

    protected function normalize($row, string $type)
    {
        $user = $row->user;

        return (object) [
            'id' => $row->id,
            'user_type' => $type,
            'user_name' => $user?->name,
            'user_email' => $user?->email,
            'action' => $row->action,
            'module' => $row->module,
            'log_type' => $row->log_type,
            'description' => $row->description,
            'ip_address' => $row->ip_address,
            'created_at' => $row->created_at,
            'reference_type' => $row->subject_type ?? null,
            'reference_id' => $row->subject_id ?? null,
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
}
