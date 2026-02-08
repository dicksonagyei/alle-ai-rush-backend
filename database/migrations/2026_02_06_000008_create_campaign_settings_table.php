<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('campaign_settings', function (Blueprint $table) {
            $table->id();
            $table->dateTime('start_at');
            $table->dateTime('end_at');
            $table->integer('max_spins');
            $table->integer('spins_count')->default(0);
            $table->boolean('is_paused')->default(false);
            $table->string('terms_url')->nullable();
            $table->string('odds_url')->nullable();
            $table->text('no_purchase_info')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('campaign_settings');
    }
};
