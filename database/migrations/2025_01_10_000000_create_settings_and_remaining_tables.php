<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->json('value');
            $table->timestamps();
        });

        Schema::create('display_layouts', function (Blueprint $table) {
            $table->id();
            $table->string('layout_type'); // standard-list, dim-sum-grid, card-grid, traditional-chinese
            $table->string('page_type')->default('display'); // display, order
            $table->json('config');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('event_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->integer('min_guests');
            $table->integer('max_guests');
            $table->integer('price_per_person');
            $table->integer('deposit_required')->default(0);
            $table->json('included_items')->nullable(); // menu item IDs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('display_sessions', function (Blueprint $table) {
            $table->id();
            $table->string('session_id');
            $table->string('display_type'); // mobile, tv
            $table->json('viewport')->nullable();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('ended_at')->nullable();

            $table->index('display_type');
            $table->index('started_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('display_sessions');
        Schema::dropIfExists('event_packages');
        Schema::dropIfExists('display_layouts');
        Schema::dropIfExists('settings');
    }
};
