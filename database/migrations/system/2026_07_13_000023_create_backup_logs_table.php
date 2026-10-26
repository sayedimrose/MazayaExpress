<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('database_name', 100);
            $table->string('file_name', 500);
            $table->bigInteger('file_size')->nullable()->comment('File size in bytes');
            $table->string('file_path', 1000)->nullable();
            $table->string('checksum', 64)->nullable();
            $table->enum('status', ['running', 'success', 'failed'])->default('running');
            $table->enum('type', ['full', 'incremental', 'schema'])->default('full');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'database_name', 'status']);
            $table->index(['company_id', 'type', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_logs');
    }
};
