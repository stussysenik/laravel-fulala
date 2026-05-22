<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_tables', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('capacity');
            $table->string('shape')->default('round'); // round, square, rectangle
            $table->string('status')->default('available'); // available, occupied, reserved, cleaning
            $table->foreignId('floor_plan_id')->nullable()->constrained()->nullOnDelete();
            $table->json('position')->nullable(); // {x, y, width, height, rotation}
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('floor_plan_id');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_tables');
    }
};
