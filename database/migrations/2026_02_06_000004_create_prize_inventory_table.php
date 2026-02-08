<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prize_inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prize_id')->constrained('prizes');
            $table->integer('total_cap')->nullable();
            $table->integer('remaining')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prize_inventories');
    }
};
