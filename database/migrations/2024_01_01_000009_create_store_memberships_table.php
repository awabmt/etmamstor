<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('role', 30)->default('customer'); // owner, admin, staff, marketer, customer
            $table->string('status', 30)->default('active'); // active, suspended, invited
            $table->timestamp('invited_at')->nullable();
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'store_id']);
            $table->index(['store_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_memberships');
    }
};
