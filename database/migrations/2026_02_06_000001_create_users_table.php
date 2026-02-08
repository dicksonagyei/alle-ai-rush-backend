<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('password')->nullable();
            $table->string('google_id')->nullable()->unique();
            $table->string('phone')->nullable();
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('referral_code')->unique();
            $table->string('stripe_customer_id')->nullable()->unique();
            $table->string('primary_payment_method_id')->nullable()->unique();
            $table->string('last_ip')->nullable();
            $table->string('role')->default('user');
            $table->integer('extra_spin_credits')->default(0);
            $table->integer('referral_rewarded_groups')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
