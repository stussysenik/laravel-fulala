<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');                     // English
            $table->string('name_local')->nullable();    // Czech
            $table->string('name_chinese')->nullable();  // 中文
            $table->text('description')->nullable();
            $table->integer('price');                    // CZK whole units
            $table->integer('price_eur')->nullable();
            $table->string('item_code')->nullable();     // S1, F2, N3
            $table->string('quantity')->nullable();      // "3ks", "6ks"
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_sweet')->default(false);
            $table->boolean('is_gluten_free')->default(false);
            $table->string('image_url')->nullable();
            $table->json('price_tiers')->nullable();     // [{quantity: "6ks", price: 185}, ...]
            $table->json('allergen_numbers')->nullable(); // [1, 6, 11]
            $table->json('allergen_codes')->nullable();   // ["1a", "2", "6"]
            $table->json('allergen_details')->nullable(); // ["peanuts", "tree nuts"]
            $table->json('dietary_tags')->nullable();     // ["vegetarian", "halal"]
            $table->json('nutritional_highlights')->nullable(); // ["High Protein"]
            $table->integer('portion_grams')->nullable();
            $table->string('serving_size')->nullable();
            $table->json('modifiers')->nullable();       // {noodleType: [...], spiceLevel: [...]}
            $table->json('drink_options')->nullable();   // {temperatures: [...], addOns: [...]}
            $table->integer('sort_order')->default(0);
            $table->timestamp('last_modified_at')->useCurrent();
            $table->integer('modification_count')->default(0);
            $table->timestamps();

            $table->index(['category_id', 'sort_order']);
            $table->index('is_available');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
