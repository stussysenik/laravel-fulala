<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\Restaurant;
use App\Models\RestaurantTable;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Fulala Restaurant ──
        $restaurant = Restaurant::factory('fulala', 'FULALA');

        $categories = [
            ['name' => 'Steamed Dumplings', 'name_local' => 'Plněné knedlíčky', 'slug' => 'dumplings', 'sort_order' => 1],
            ['name' => 'Noodle Soups', 'name_local' => 'Polévky s nudlemi', 'slug' => 'noodles', 'sort_order' => 2],
            ['name' => 'Snacks', 'name_local' => 'Přesnídávky', 'slug' => 'snacks', 'sort_order' => 3],
            ['name' => 'Drinks', 'name_local' => 'Nápoje', 'slug' => 'drinks', 'sort_order' => 4],
        ];

        foreach ($categories as $cat) {
            Category::create($cat + ['restaurant_id' => $restaurant->id]);
        }

        $dumplings = Category::where('slug', 'dumplings')->first();
        $noodles = Category::where('slug', 'noodles')->first();

        $menuItems = [
            // Dumplings
            ['category_id' => $dumplings->id, 'name' => 'Har Gow', 'name_local' => 'Har Gow', 'name_chinese' => '虾饺', 'price' => 165, 'item_code' => 'S1', 'is_featured' => true, 'price_tiers' => [['quantity' => '4ks', 'price' => 165], ['quantity' => '6ks', 'price' => 230]], 'allergen_numbers' => [1, 2, 6], 'allergen_codes' => ['1a', '2', '6'], 'sort_order' => 1],
            ['category_id' => $dumplings->id, 'name' => 'Pork & Cabbage', 'name_local' => 'Vepřové se zelím', 'name_chinese' => '猪肉白菜饺', 'price' => 155, 'item_code' => 'S2', 'price_tiers' => [['quantity' => '4ks', 'price' => 155], ['quantity' => '6ks', 'price' => 215]], 'allergen_numbers' => [1], 'allergen_codes' => ['1a'], 'sort_order' => 2],
            ['category_id' => $dumplings->id, 'name' => 'Beef & Onion', 'name_local' => 'Hovězí s cibulí', 'name_chinese' => '牛肉洋葱饺', 'price' => 175, 'item_code' => 'S3', 'price_tiers' => [['quantity' => '4ks', 'price' => 175], ['quantity' => '6ks', 'price' => 245]], 'allergen_numbers' => [1], 'allergen_codes' => ['1a'], 'sort_order' => 3],
            ['category_id' => $dumplings->id, 'name' => 'Chicken & Cheese', 'name_local' => 'Kuřecí se sýrem', 'name_chinese' => '鸡肉芝士饺', 'price' => 165, 'item_code' => 'S4', 'price_tiers' => [['quantity' => '4ks', 'price' => 165], ['quantity' => '6ks', 'price' => 230]], 'allergen_numbers' => [1, 7], 'allergen_codes' => ['1a', '7'], 'sort_order' => 4],
            ['category_id' => $dumplings->id, 'name' => 'Custard Bun', 'name_local' => 'Knedlíček s pudinkem', 'name_chinese' => '奶黄包', 'price' => 145, 'is_sweet' => true, 'item_code' => 'S5', 'price_tiers' => [['quantity' => '3ks', 'price' => 145]], 'allergen_numbers' => [1, 3, 7], 'allergen_codes' => ['1a', '3', '7'], 'sort_order' => 5],
            // Noodles
            ['category_id' => $noodles->id, 'name' => 'Braised Beef Brisket', 'name_local' => 'Dušené hovězí', 'name_chinese' => '红烧牛肉面', 'price' => 215, 'item_code' => 'N1', 'is_featured' => true, 'allergen_numbers' => [1], 'allergen_codes' => ['1a'], 'sort_order' => 1],
            ['category_id' => $noodles->id, 'name' => 'Minced Pork', 'name_local' => 'Mleté vepřové', 'name_chinese' => '炸酱面', 'price' => 185, 'item_code' => 'N2', 'allergen_numbers' => [1, 6], 'allergen_codes' => ['1a', '6'], 'sort_order' => 2],
            ['category_id' => $noodles->id, 'name' => 'Eggplant Vegetarian', 'name_local' => 'Lilková vegetariánská', 'name_chinese' => '素茄子面', 'price' => 165, 'item_code' => 'N3', 'dietary_tags' => ['vegetarian'], 'allergen_numbers' => [1, 6], 'allergen_codes' => ['1a', '6'], 'sort_order' => 3],
        ];

        foreach ($menuItems as $item) {
            MenuItem::create($item + ['restaurant_id' => $restaurant->id]);
        }

        // Tables
        for ($i = 1; $i <= 8; $i++) {
            RestaurantTable::create([
                'name' => "Table {$i}",
                'capacity' => $i <= 4 ? 2 : 4,
                'shape' => 'round',
                'restaurant_id' => $restaurant->id,
            ]);
        }

        // Settings
        foreach ([
            'hero_title' => 'FULALA',
            'hero_subtitle' => 'Old School New Soul',
            'address' => 'Kostečná 121/3, Prague 1',
            'hours' => 'Mon–Sun 11:00–22:00',
            'phone' => '+420 123 456 789',
            'email' => 'ahoj@fulala.cz',
            'color_primary' => '#EF4136',
            'color_bg' => '#FCEBDC',
            'color_text' => '#6B3900',
        ] as $key => $value) {
            Setting::create(['key' => $key, 'value' => $value, 'restaurant_id' => $restaurant->id]);
        }

        // Admin user
        User::create([
            'name' => 'Fulala Admin',
            'email' => 'admin@fulala.cz',
            'password' => 'admin123',
            'role' => 'owner',
        ]);
    }
}
