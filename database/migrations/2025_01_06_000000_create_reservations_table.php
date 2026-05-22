<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('table'); // table, space
            $table->foreignId('table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();
            $table->string('guest_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->integer('party_size');
            $table->date('date');
            $table->string('time_slot');  // "18:00"
            $table->string('end_time')->nullable();
            $table->string('event_type')->nullable(); // party, meeting, dinner, workshop, other
            $table->string('status')->default('pending');
            // pending, confirmed, seated, completed, cancelled, no_show
            $table->text('notes')->nullable();
            $table->text('special_requests')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamps();

            $table->index(['date', 'time_slot']);
            $table->index(['table_id', 'date']);
            $table->index(['status', 'date']);
            $table->index('phone');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
