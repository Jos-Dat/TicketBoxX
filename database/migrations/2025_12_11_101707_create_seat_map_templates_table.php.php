<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('seat_map_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('note')->nullable();
            // lưu cấu trúc layout dạng JSON (rows/cols/areas/sections/segments)
            $table->json('layout_data')->nullable();
            $table->timestamps();
        });

        Schema::create('seat_map_template_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('seat_map_templates')->cascadeOnDelete();
            $table->string('seat_code'); // A1, B2...
            $table->string('area_code')->nullable(); // VIP / BASE ...
            $table->string('row')->nullable();
            $table->integer('col')->nullable();
            $table->timestamps();
            $table->unique(['template_id', 'seat_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seat_map_template_seats');
        Schema::dropIfExists('seat_map_templates');
    }
};
