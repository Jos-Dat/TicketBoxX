<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seat_holds', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('seat_id');
            $table->unsignedBigInteger('user_id')->nullable();

            $table->enum('status', ['holding', 'expired'])->default('holding');

            // lúc hết hạn
            $table->dateTime('expires_at');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seat_holds');
    }
};