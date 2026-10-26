<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class ItemImageValidator
{
    protected const EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    protected const CHUNK = 1000;

    public function scan(): array
    {
        $dir = public_path('products-images');
        $barcodes = [];
        $seen = [];
        $imageFiles = 0;

        if (!is_dir($dir) || scandir($dir) === false) {
            return [
                'directory' => $dir,
                'exists' => is_dir($dir),
                'image_files' => 0,
                'numeric_files' => 0,
                'barcodes' => [],
            ];
        }

        foreach (scandir($dir) as $file) {
            if ($file === '.' || $file === '..' || is_dir($dir . DIRECTORY_SEPARATOR . $file)) {
                continue;
            }
            $pathInfo = pathinfo($file);
            if (!in_array(strtolower((string) ($pathInfo['extension'] ?? '')), self::EXTENSIONS, true)) {
                continue;
            }
            $imageFiles++;
            $filename = (string) $pathInfo['filename'];
            if (preg_match('/^\d+$/', $filename) && !isset($seen[$filename])) {
                $seen[$filename] = true;
                $barcodes[] = $filename;
            }
        }

        return [
            'directory' => $dir,
            'exists' => true,
            'image_files' => $imageFiles,
            'numeric_files' => count($barcodes),
            'barcodes' => $barcodes,
        ];
    }

    public function run(?array $scan = null): array
    {
        $scan ??= $this->scan();
        $before = $this->counts();

        if ($scan['exists']) {
            DB::connection('mysql')->table('items')->update(['has_image' => false]);

            foreach (array_chunk($scan['barcodes'], self::CHUNK) as $chunk) {
                DB::connection('mysql')->table('items')
                    ->whereIn('barcode_no', $chunk)
                    ->update(['has_image' => true]);
            }
        }

        $after = $this->counts();

        return [
            'before' => $before,
            'after' => $after,
            'matched_barcodes' => $scan['numeric_files'],
            'image_files' => $scan['image_files'],
        ];
    }

    public function counts(): array
    {
        $total = DB::connection('mysql')->table('items')->count();
        $with = DB::connection('mysql')->table('items')->where('has_image', true)->count();

        return [
            'total' => $total,
            'with_image' => $with,
            'without_image' => $total - $with,
        ];
    }
}
