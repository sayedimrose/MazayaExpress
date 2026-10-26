<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('session_id', 255)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->foreignId('device_id')->nullable()->constrained('user_devices')->nullOnDelete();
            $table->enum('event_type', [
                'created', 'updated', 'deleted', 'restored', 'imported', 'exported',
                'logged_in', 'logged_out', 'failed_login', 'permission_denied',
                'password_changed', 'email_changed', '2fa_enabled', '2fa_disabled',
                'settings_changed', 'api_key_created', 'api_key_revoked',
            ]);
            $table->string('table_name', 255)->nullable();
            $table->string('record_id', 100)->nullable();
            $table->string('field_name', 255)->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();
            $table->text('change_summary')->nullable();
            $table->string('request_method', 10)->nullable();
            $table->text('request_url')->nullable();
            $table->json('request_payload')->nullable();
            $table->integer('response_status_code')->nullable();
            $table->integer('duration_ms')->nullable();
            $table->string('location_city', 100)->nullable();
            $table->string('location_country', 100)->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['company_id', 'event_type', 'created_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['table_name', 'record_id']);
            $table->index('created_at');
            $table->index('ip_address');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
