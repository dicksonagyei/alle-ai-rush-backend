<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('spins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users');
            $table->foreignId('prize_id')->constrained('prizes');
            $table->string('status');
            $table->foreignId('payment_id')->nullable()->constrained('payments');
            $table->string('ip_address')->nullable();
            $table->foreignId('referral_source_user_id')->nullable()->constrained('users');
            $table->timestamp('expires_at')->nullable();
            $table->string('payout_status')->nullable();
            $table->timestamp('payout_paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('spins');
    }
};
