<?php

namespace App\Console\Commands;

use App\Support\ItemImageValidator;
use Illuminate\Console\Command;

class SyncItemImages extends Command
{
    protected $signature = 'items:sync-images';

    protected $description = 'Set has_image on items based on barcode-named image files present in public/products-images';

    public function handle(): int
    {
        $validator = app(ItemImageValidator::class);
        $scan = $validator->scan();

        if (!$scan['exists']) {
            $this->error('Directory not found: ' . $scan['directory']);
            return Command::FAILURE;
        }

        $result = $validator->run($scan);

        $this->info(sprintf(
            'Done. items_with_image=%d items_without_image=%d barcode_files=%d image_files=%d',
            $result['after']['with_image'],
            $result['after']['without_image'],
            $result['matched_barcodes'],
            $result['image_files'],
        ));

        return Command::SUCCESS;
    }
}
