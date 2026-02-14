<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('domain');
            $table->string('type', 30)->default('trial_subdomain'); // trial_subdomain, custom_domain
            $table->string('status', 30)->default('pending_verification'); // pending_verification, active, failed
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('ssl_issued_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->unique('domain');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('store_domains');
    }
};
