<?php

namespace App\Console\Commands;

use App\Support\SearchIndexer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BuildSearchKeys extends Command
{
    protected $signature = 'items:build-search-keys {--chunk=1000}';

    protected $description = 'Backfill the phonetic search_key column on the items table';

    public function handle(): int
    {
        $chunk = (int) $this->option('chunk');
        $updated = 0;
        $started = now();

        DB::connection('mysql')
            ->table('items')
            ->select('id', 'item_description', 'item_description_2')
            ->orderBy('id')
            ->chunkById($chunk, function ($rows) use (&$updated, $chunk) {
                $when = [];
                $binds = [];
                $ids = [];
                foreach ($rows as $row) {
                    $key = SearchIndexer::buildSearchKey((string) $row->item_description, (string) $row->item_description_2);
                    $ids[] = (int) $row->id;
                    $when[] = 'WHEN ? THEN ?';
                    $binds[] = (int) $row->id;
                    $binds[] = $key;
                    $updated++;
                }
                if ($ids === []) return;

                $idPlaceholders = implode(',', array_fill(0, count($ids), '?'));
                $sql = "UPDATE items SET search_key = CASE id " . implode(' ', $when) . " END WHERE id IN ({$idPlaceholders})";
                DB::connection('mysql')->statement($sql, array_merge($binds, $ids));

                if ($updated % ($chunk * 5) === 0) {
                    $this->info("Processed {$updated} items...");
                }
            });

        $this->info(sprintf('Backfilled search_key for %d items in %s.', $updated, $started->diffInSeconds(now()) . 's'));

        return Command::SUCCESS;
    }
}
