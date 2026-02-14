<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_usage', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('period', 7); // YYYY-MM
            $table->unsignedInteger('products_count')->default(0);
            $table->unsignedInteger('staff_count')->default(0);
            $table->unsignedInteger('orders_this_month')->default(0);
            $table->decimal('sales_this_month', 14, 2)->default(0);
            $table->unsignedInteger('coupons_count')->default(0);
            $table->unsignedInteger('banners_count')->default(0);
            $table->timestamps();

            $table->unique(['store_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_usage');
    }
};
