<?php

namespace App\Http\Controllers\Management;

use App\Http\Controllers\Controller;
use App\Support\ItemImageValidator;
use App\Support\StaffRecorder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagementItemImageController extends Controller
{
    public function index()
    {
        $validator = app(ItemImageValidator::class);
        $scan = $validator->scan();
        $counts = $validator->counts();

        return view('management.catalog.images', [
            'total_items' => $counts['total'],
            'with_image' => $counts['with_image'],
            'without_image' => $counts['without_image'],
            'image_files' => $scan['image_files'],
            'barcode_files' => $scan['numeric_files'],
            'directory' => $scan['directory'],
        ]);
    }

    public function validate(Request $request): RedirectResponse
    {
        $validator = app(ItemImageValidator::class);
        $scan = $validator->scan();

        if (!$scan['exists']) {
            return redirect()->route('management.items.images')
                ->with('error', 'Image directory not found: ' . $scan['directory']);
        }

        $result = $validator->run($scan);
        $after = $result['after'];

        app(StaffRecorder::class)->activity(
            StaffRecorder::TYPE_MANAGEMENT,
            Auth::guard('management')->id(),
            'items_images_validated',
            'Item image validation run against ' . $scan['directory'] . '.',
            'catalog',
            'info',
            [
                'image_files' => $result['image_files'],
                'barcode_files' => $result['matched_barcodes'],
                'items_with_image' => $after['with_image'],
                'items_without_image' => $after['without_image'],
                'changed' => [
                    'to_1' => $after['with_image'] - $result['before']['with_image'],
                    'to_0' => $after['without_image'] - $result['before']['without_image'],
                ],
            ],
        );

        return redirect()->route('management.items.images')
            ->with('success', sprintf(
                'Validation complete. %d barcode-named image file(s) matched %d item(s); %d items now marked as having an image, %d without.',
                $result['matched_barcodes'],
                $after['with_image'],
                $after['with_image'],
                $after['without_image'],
            ));
    }
}
