<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::table('security_events', function (Blueprint $table) {
            $table->string('event_type', 100)->change();
        });
    }

    public function down(): void
    {
        Schema::table('security_events', function (Blueprint $table) {
            $table->enum('event_type', [
                'brute_force', 'suspicious_login', 'new_device', '2fa_disabled',
                'password_changed', 'permission_escalation', 'api_abuse',
                'data_export', 'mass_delete', 'geolocation_anomaly',
                'email_changed', 'phone_changed', 'phone_verified',
            ])->change();
        });
    }
};