<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('event_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->foreignId('ticket_type_id')->nullable()->constrained('ticket_types')->nullOnDelete();
            $table->string('seat_code'); // A1, B2...
            $table->string('row')->nullable();
            $table->integer('col')->nullable();
            // KHÔNG cần price (dùng price của ticket_type)
            // $table->decimal('price', 12, 2)->default(0);
            $table->string('status')->default('available'); // available|locked|booked
            $table->dateTime('locked_until')->nullable();
            $table->timestamps();
            $table->unique(['event_id', 'seat_code']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_seats');
    }
};
