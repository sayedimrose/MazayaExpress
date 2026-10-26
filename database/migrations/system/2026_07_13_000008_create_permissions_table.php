<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'system';

    public function up(): void
    {
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('name', 100);
            $table->string('guard_name', 50)->default('web');
            $table->string('display_name', 255)->nullable();
            $table->string('group', 100)->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'name', 'guard_name']);
            $table->index(['company_id', 'group']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permissions');
    }
};
