<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('scheduled_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('command', 500);
            $table->text('description')->nullable();
            $table->string('frequency', 100);
            $table->string('cron_expression', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_run_at')->nullable();
            $table->enum('last_status', ['running', 'success', 'failed', 'never'])->default('never');
            $table->timestamps();

            $table->index('is_active');
            $table->index('last_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduled_tasks');
    }
};
