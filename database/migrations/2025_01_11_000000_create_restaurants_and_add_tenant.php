<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurants', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();           // fulala, dimsum-express, etc
            $table->string('name');                      // Display name
            $table->string('domain')->nullable();        // fulala.cz
            $table->json('brand')->nullable();           // {colors, fonts, logo}
            $table->json('location')->nullable();        // {address, hours, phone, email}
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Add restaurant_id to all tenant-scoped tables
        foreach (['categories', 'menu_items', 'orders', 'restaurant_tables',
                  'reservations', 'floor_plans', 'qr_codes', 'gallery_items',
                  'media', 'settings', 'display_layouts', 'event_packages'] as $table) {
            Schema::table($table, function (Blueprint $t) {
                $t->foreignId('restaurant_id')->nullable()->constrained()->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'categories', 'menu_items', 'orders', 'restaurant_tables',
            'reservations', 'floor_plans', 'qr_codes', 'gallery_items',
            'media', 'settings', 'display_layouts', 'event_packages'
        ] as $table) {
            Schema::table($table, fn (Blueprint $t) => $t->dropConstrainedForeignId('restaurant_id'));
        }
        Schema::dropIfExists('restaurants');
    }
};
