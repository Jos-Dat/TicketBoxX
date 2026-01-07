<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('svg_group_id')->nullable(); // optional mapping to <g id="...">
            $table->text('note')->nullable();
            $table->timestamps();
        });

        Schema::create('seats', function (Blueprint $table) {
            $table->id();
            $table->string('seat_code'); // A1, B2
            $table->foreignId('event_id')->constrained()->cascadeOnDelete();
            $table->string('row')->nullable();
            $table->integer('number')->nullable();
            $table->foreignId('section_id')->nullable()->constrained('sections')->nullOnDelete();
            $table->decimal('price', 10, 2)->default(0);
            $table->enum('status', ['available', 'hold', 'sold'])->default('available');
            $table->timestamp('hold_expire_at')->nullable();
            $table->string('hold_token')->nullable();
            $table->string('held_by')->nullable(); // session or user
            $table->timestamps();

            $table->unique(['event_id', 'seat_code']);
        });

        Schema::table('seats', function (Blueprint $table) {
            $table->index(['event_id', 'status']);
        });

        // ensure events table has svg_path
        if (!Schema::hasColumn('events', 'svg_path')) {
            Schema::table('events', function (Blueprint $t) {
                $t->string('svg_path')->nullable()->after('banner');
            });
        }
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $t) {
            if (Schema::hasColumn('events', 'svg_path')) {
                $t->dropColumn('svg_path');
            }
        });
        Schema::dropIfExists('seats');
        Schema::dropIfExists('sections');
    }
};