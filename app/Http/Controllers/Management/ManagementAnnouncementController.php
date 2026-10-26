<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManagementAnnouncementController extends Controller
{
    protected const PER_PAGE = 25;

    public function index(Request $request): View
    {
        $status = (string) $request->input('status');
        if (!in_array($status, Announcement::STATUSES, true)) {
            $status = '';
        }

        $announcements = Announcement::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->orderByDesc('sort_order')
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString();

        $statusCounts = Announcement::query()
            ->selectRaw('status, COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        return view('management.announcements.index', [
            'announcements' => $announcements,
            'status' => $status,
            'statusCounts' => $statusCounts,
            'total' => Announcement::count(),
            'displayModes' => Announcement::displayModes(),
            'types' => Announcement::types(),
        ]);
    }

    public function create(): View
    {
        return view('management.announcements.create', [
            'displayModes' => Announcement::displayModes(),
            'types' => Announcement::types(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validated($request);
        $validated['image'] = $this->handleImage($request);

        $announcement = Announcement::create($validated);

        $this->record('announcement_created', 'Created announcement "' . $announcement->title_en . '".', ['announcement_id' => $announcement->id]);

        return redirect()->route('management.announcements')->with('success', 'Announcement created.');
    }

    public function edit(int $id): View
    {
        $announcement = Announcement::findOrFail($id);

        return view('management.announcements.edit', [
            'announcement' => $announcement,
            'displayModes' => Announcement::displayModes(),
            'types' => Announcement::types(),
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $announcement = Announcement::findOrFail($id);
        $validated = $this->validated($request);

        $newImage = $this->handleImage($request);
        if ($newImage) {
            $this->deleteImage($announcement->image);
            $validated['image'] = $newImage;
        }

        $announcement->update($validated);

        $this->record('announcement_updated', 'Updated announcement "' . $announcement->title_en . '".', ['announcement_id' => $announcement->id]);

        return redirect()->route('management.announcements')->with('success', 'Announcement updated.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $announcement = Announcement::findOrFail($id);
        $announcement->status = $announcement->status === 'active' ? 'inactive' : 'active';
        $announcement->save();

        $this->record(
            $announcement->status === 'active' ? 'announcement_activated' : 'announcement_deactivated',
            'Announcement "' . $announcement->title_en . '" marked ' . $announcement->status . '.',
            ['announcement_id' => $announcement->id],
        );

        return redirect()->route('management.announcements')->with('success', 'Announcement marked ' . $announcement->status . '.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $announcement = Announcement::findOrFail($id);
        $title = $announcement->title_en;
        $this->deleteImage($announcement->image);
        $announcement->delete();

        $this->record('announcement_deleted', 'Deleted announcement "' . $title . '".', ['announcement_id' => $id]);

        return redirect()->route('management.announcements')->with('success', 'Announcement deleted.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'type' => ['required', 'in:ad,post'],
            'title_en' => ['required', 'string', 'max:255'],
            'title_ar' => ['nullable', 'string', 'max:255'],
            'body_en' => ['nullable', 'string', 'max:5000'],
            'body_ar' => ['nullable', 'string', 'max:5000'],
            'action_label_en' => ['nullable', 'string', 'max:100'],
            'action_label_ar' => ['nullable', 'string', 'max:100'],
            'action_url' => ['nullable', 'string', 'max:500'],
            'display_mode' => ['required', 'in:once,every_time'],
            'status' => ['required', 'in:active,inactive'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999999'],
        ]);
    }

    protected function handleImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $file = $request->file('image');
        if (!$file->isValid()) {
            return null;
        }

        $request->validate([
            'image' => ['image', 'mimes:jpeg,jpg,png,webp', 'max:5120'],
        ]);

        $dir = public_path('announcements');
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $name = 'ann_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $file->getClientOriginalExtension();
        $file->move($dir, $name);

        return $name;
    }

    protected function deleteImage(?string $image): void
    {
        if (!$image) {
            return;
        }

        $path = public_path('announcements/' . ltrim($image, '/'));
        if (is_file($path)) {
            @unlink($path);
        }
    }

    protected function record(string $action, string $description, array $metadata = []): void
    {
        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            $action,
            $description,
            'announcements',
            'info',
            $metadata,
        );
    }
}
