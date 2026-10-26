<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('ip_whitelist', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('ip_address', 45);
            $table->string('cidr_range', 50)->nullable();
            $table->text('description')->nullable();
            $table->enum('purpose', ['admin', 'integration', 'sftp', 'api'])->default('admin');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['company_id', 'ip_address', 'purpose']);
            $table->index(['company_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ip_whitelist');
    }
};
