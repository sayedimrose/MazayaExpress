<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * PushNotifier records an audit row with status "skipped" whenever the device
 * push could not be sent (FCM not configured, or nobody to send it to). The
 * original status enum only allowed queued/sent/failed, so MySQL rejected the
 * insert and the row was silently lost — the admin notification log therefore
 * never showed push attempts. Widen the enum so those rows are recorded.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::connection('system')->hasTable('customer_notifications')) {
            return;
        }

        $column = DB::connection('system')
            ->selectOne("SHOW COLUMNS FROM customer_notifications WHERE Field = 'status'");

        if ($column && str_contains((string) $column->Type, "'skipped'")) {
            return; // already widened
        }

        DB::connection('system')->statement(
            "ALTER TABLE customer_notifications MODIFY status ENUM('queued','sent','failed','skipped') NOT NULL DEFAULT 'sent'"
        );
    }

    public function down(): void
    {
        if (!Schema::connection('system')->hasTable('customer_notifications')) {
            return;
        }

        DB::connection('system')->statement(
            "ALTER TABLE customer_notifications MODIFY status ENUM('queued','sent','failed') NOT NULL DEFAULT 'sent'"
        );
    }
};
