<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::create('order_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('label_en', 100)->default('');
            $table->string('label_ar', 100)->default('');
            $table->string('badge_class', 150)->default('');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('order_statuses')->insert([
            [
                'code' => 'pending',
                'label_en' => 'Pending',
                'label_ar' => 'قيد المراجعة',
                'badge_class' => 'bg-[#E8E6E1] text-[#6B7280]',
                'sort_order' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'confirmed',
                'label_en' => 'Confirmed',
                'label_ar' => 'مؤكد',
                'badge_class' => 'bg-[#D4EDDA] text-[#1B4332]',
                'sort_order' => 2,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'preparing',
                'label_en' => 'Preparing',
                'label_ar' => 'قيد التجهيز',
                'badge_class' => 'bg-[#D4EDDA] text-[#1B4332]',
                'sort_order' => 3,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'out_for_delivery',
                'label_en' => 'Out for Delivery',
                'label_ar' => 'في الطريق إليك',
                'badge_class' => 'bg-[#FFE0B2] text-[#E08520]',
                'sort_order' => 4,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'ready_for_pickup',
                'label_en' => 'Ready for Pickup',
                'label_ar' => 'جاهز للاستلام',
                'badge_class' => 'bg-[#FFE0B2] text-[#E08520]',
                'sort_order' => 5,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'delivered',
                'label_en' => 'Delivered',
                'label_ar' => 'تم التوصيل',
                'badge_class' => 'bg-[#D4EDDA] text-[#1B4332]',
                'sort_order' => 6,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'cancelled',
                'label_en' => 'Cancelled',
                'label_ar' => 'ملغي',
                'badge_class' => 'bg-red-100 text-red-500',
                'sort_order' => 7,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'code' => 'returned',
                'label_en' => 'Returned',
                'label_ar' => 'مرتجع',
                'badge_class' => 'bg-red-100 text-red-500',
                'sort_order' => 8,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('order_statuses');
    }
};
