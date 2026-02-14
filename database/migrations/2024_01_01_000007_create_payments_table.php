<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subscription_id')->nullable()->constrained()->nullOnDelete();
            $table->string('payable_type')->nullable(); // subscription, domain_order, etc.
            $table->unsignedBigInteger('payable_id')->nullable();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 5)->default('SAR');
            $table->string('status', 30)->default('pending'); // pending, completed, failed, refunded
            $table->string('gateway')->nullable();
            $table->string('gateway_payment_id')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['payable_type', 'payable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
