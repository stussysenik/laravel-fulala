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
        $r = \App\Models\Restaurant::firstOrCreate(
            ['slug' => 'fulala'],
            ['name' => 'FULALA', 'brand' => ['color_primary' => '#EF4136', 'color_bg' => '#FCEBDC', 'color_text' => '#6B3900', 'font_display' => 'Chewy', 'font_body' => 'Outfit'], 'location' => ['address' => 'TBD', 'hours' => 'Mon–Sun 11:00–22:00']]
        );
        $r->update([
            'domain' => 'fulala.cz',
            'location' => [
                'address' => 'Kostečná 121/3, 110 00 Prague 1',
                'hours' => 'Mon–Sun 11:00–22:00',
                'phone' => '+420 123 456 789',
                'email' => 'ahoj@fulala.cz',
                'lat' => 50.0877,
                'lng' => 14.4179,
            ],
        ]);

        // ─── Categories ───
        $cats = [
            ['name' => 'Steamed Dumplings','name_local' => 'Plněné knedlíčky','name_chinese' => '蒸饺','slug' => 'dumplings','sort_order' => 1],
            ['name' => 'Pan-Fried Dumplings','name_local' => 'Smažené knedlíčky','name_chinese' => '煎饺','slug' => 'pan-fried','sort_order' => 2],
            ['name' => 'Noodle Soups','name_local' => 'Polévky s nudlemi','name_chinese' => '汤面','slug' => 'noodles','sort_order' => 3],
            ['name' => 'Dry Noodles','name_local' => 'Suché nudle','name_chinese' => '拌面','slug' => 'dry-noodles','sort_order' => 4],
            ['name' => 'Rice Dishes','name_local' => 'Rýžové pokrmy','name_chinese' => '饭类','slug' => 'rice','sort_order' => 5],
            ['name' => 'Snacks & Sides','name_local' => 'Přesnídávky','name_chinese' => '小吃','slug' => 'snacks','sort_order' => 6],
            ['name' => 'Vegetables','name_local' => 'Zelenina','name_chinese' => '蔬菜','slug' => 'vegetables','sort_order' => 7],
            ['name' => 'Sweet','name_local' => 'Sladké','name_chinese' => '甜品','slug' => 'sweet','sort_order' => 8],
            ['name' => 'Drinks','name_local' => 'Nápoje','name_chinese' => '饮品','slug' => 'drinks','sort_order' => 9],
        ];

        foreach ($cats as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug'], 'restaurant_id' => $r->id], $cat + ['restaurant_id' => $r->id]);
        }

        $d = Category::where('slug', 'dumplings')->first()->id;
        $pf = Category::where('slug', 'pan-fried')->first()->id;
        $n = Category::where('slug', 'noodles')->first()->id;
        $dn = Category::where('slug', 'dry-noodles')->first()->id;
        $ri = Category::where('slug', 'rice')->first()->id;
        $sn = Category::where('slug', 'snacks')->first()->id;
        $ve = Category::where('slug', 'vegetables')->first()->id;
        $sw = Category::where('slug', 'sweet')->first()->id;
        $dr = Category::where('slug', 'drinks')->first()->id;

        $items = [
            // ── Steamed Dumplings ──
            ['category_id' => $d, 'name' => 'Har Gow','name_local' => 'Har Gow','name_chinese' => '虾饺','description' => 'Crystal shrimp dumplings with bamboo shoots','price' => 165,'item_code' => 'D1','is_featured' => true,'price_tiers' => '[{"quantity":"4ks","price":165},{"quantity":"6ks","price":230}]','allergen_numbers' => '[1,2,6]','allergen_codes' => '["1a","2","6"]','sort_order' => 1],
            ['category_id' => $d, 'name' => 'Pork & Cabbage','name_local' => 'Vepřové se zelím','name_chinese' => '猪肉白菜饺','description' => 'Classic pork and Napa cabbage','price' => 155,'item_code' => 'D2','price_tiers' => '[{"quantity":"4ks","price":155},{"quantity":"6ks","price":215}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 2],
            ['category_id' => $d, 'name' => 'Beef & Onion','name_local' => 'Hovězí s cibulí','name_chinese' => '牛肉洋葱饺','description' => 'Premium beef with spring onion','price' => 175,'item_code' => 'D3','price_tiers' => '[{"quantity":"4ks","price":175},{"quantity":"6ks","price":245}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 3],
            ['category_id' => $d, 'name' => 'Chicken & Mushroom','name_local' => 'Kuřecí s houbami','name_chinese' => '鸡肉香菇饺','description' => 'Tender chicken with shiitake mushrooms','price' => 155,'item_code' => 'D4','price_tiers' => '[{"quantity":"4ks","price":155},{"quantity":"6ks","price":215}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 4],
            ['category_id' => $d, 'name' => 'Vegetable Mix','name_local' => 'Zeleninová směs','name_chinese' => '素菜饺','description' => 'Mixed seasonal vegetables','price' => 135,'item_code' => 'D5','is_gluten_free' => true,'dietary_tags' => '["vegetarian","vegan"]','price_tiers' => '[{"quantity":"4ks","price":135},{"quantity":"6ks","price":190}]','sort_order' => 5],
            ['category_id' => $d, 'name' => 'Soup Dumplings XL','name_local' => 'Polévkové knedlíčky XL','name_chinese' => '小笼包','description' => 'Soup-filled pork dumplings (8 pieces)','price' => 195,'item_code' => 'D6','is_featured' => true,'price_tiers' => '[{"quantity":"8ks","price":195}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 6],

            // ── Pan-Fried Dumplings ──
            ['category_id' => $pf,'name' => 'Pan-Fried Pork Gyoza','name_local' => 'Smažené vepřové gyoza','name_chinese' => '煎饺','description' => 'Crispy-bottom pork gyoza with dipping sauce','price' => 155,'item_code' => 'F1','price_tiers' => '[{"quantity":"5ks","price":155},{"quantity":"8ks","price":230}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 1],
            ['category_id' => $pf,'name' => 'Vegetable Gyoza','name_local' => 'Zeleninové gyoza','name_chinese' => '蔬菜煎饺','description' => 'Pan-fried vegetable dumplings','price' => 145,'item_code' => 'F2','dietary_tags' => '["vegetarian"]','price_tiers' => '[{"quantity":"5ks","price":145},{"quantity":"8ks","price":215}]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 2],

            // ── Noodle Soups ──
            ['category_id' => $n, 'name' => 'Braised Beef Brisket Noodle','name_local' => 'Hovězí nudlová polévka','name_chinese' => '红烧牛肉面','description' => 'Slow-braised beef brisket in rich broth with hand-pulled noodles','price' => 215,'item_code' => 'N1','is_featured' => true,'allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','nutritional_highlights' => '["High Protein"]','sort_order' => 1],
            ['category_id' => $n, 'name' => 'Spicy Minced Pork Noodle','name_local' => 'Pikantní vepřové nudle','name_chinese' => '担担面','description' => 'Sichuan-style spicy minced pork with sesame paste','price' => 185,'item_code' => 'N2','allergen_numbers' => '[1,5,6,11]','allergen_codes' => '["1a","5","6","11"]','sort_order' => 2],
            ['category_id' => $n, 'name' => 'Wonton Soup','name_local' => 'Wonton polévka','name_chinese' => '馄饨汤','description' => 'Delicate shrimp and pork wontons in clear broth','price' => 175,'item_code' => 'N3','price_tiers' => '[{"quantity":"6ks","price":175}]','allergen_numbers' => '[1,2,6]','allergen_codes' => '["1a","2","6"]','sort_order' => 3],
            ['category_id' => $n, 'name' => 'Chicken Noodle Soup','name_local' => 'Kuřecí nudlová polévka','name_chinese' => '鸡汤面','description' => 'Clear chicken broth with pulled noodles and bok choy','price' => 165,'item_code' => 'N4','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 4],
            ['category_id' => $n, 'name' => 'Hot & Sour Noodle Soup','name_local' => 'Pikantně kyselá polévka','name_chinese' => '酸辣面','description' => 'Spicy sour broth with noodles, tofu, and mushrooms','price' => 165,'item_code' => 'N5','dietary_tags' => '["vegetarian"]','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 5],

            // ── Dry Noodles ──
            ['category_id' => $dn,'name' => 'Zhajiang Noodles','name_local' => 'Nudle Zhajiang','name_chinese' => '炸酱面','description' => 'Thick wheat noodles with fermented soybean paste and minced pork','price' => 185,'item_code' => 'W1','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 1],
            ['category_id' => $dn,'name' => 'Sesame Noodles','name_local' => 'Sezamové nudle','name_chinese' => '麻酱面','description' => 'Cold noodles tossed in sesame sauce with cucumber','price' => 145,'item_code' => 'W2','dietary_tags' => '["vegetarian"]','allergen_numbers' => '[1,5,6,11]','allergen_codes' => '["1a","11"]','sort_order' => 2],
            ['category_id' => $dn,'name' => 'Beef Chow Fun','name_local' => 'Hovězí chow fun','name_chinese' => '干炒牛河','description' => 'Wok-fried wide rice noodles with beef and bean sprouts','price' => 195,'item_code' => 'W3','allergen_numbers' => '[1,6]','allergen_codes' => '["1a","6"]','sort_order' => 3],
            ['category_id' => $dn,'name' => 'Singapore Noodles','name_local' => 'Singapurské nudle','name_chinese' => '星洲炒米','description' => 'Curry-spiced rice vermicelli with shrimp and vegetables','price' => 199,'item_code' => 'W4','allergen_numbers' => '[2,6]','allergen_codes' => '["2","6"]','sort_order' => 4],

            // ── Rice Dishes ──
            ['category_id' => $ri,'name' => 'Fried Rice','name_local' => 'Smažená rýže','name_chinese' => '炒饭','description' => 'Wok-fried jasmine rice with egg, vegetables, and choice of protein','price' => 175,'item_code' => 'R1','modifiers' => '{"protein":["Chicken","Pork","Shrimp","Tofu"]}','sort_order' => 1],
            ['category_id' => $ri,'name' => 'Steamed Jasmine Rice','name_local' => 'Jasmínová rýže','name_chinese' => '白饭','price' => 45,'item_code' => 'R2','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 2],

            // ── Snacks ──
            ['category_id' => $sn,'name' => 'Cucumber Salad','name_local' => 'Okurkový salát','name_chinese' => '凉拌黄瓜','description' => 'Smashed cucumber in garlic sesame dressing','price' => 95,'item_code' => 'X1','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 1],
            ['category_id' => $sn,'name' => 'Edamame','name_local' => 'Edamame','name_chinese' => '毛豆','description' => 'Steamed soybeans with sea salt','price' => 85,'item_code' => 'X2','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 2],
            ['category_id' => $sn,'name' => 'Spring Rolls','name_local' => 'Jarní závitky','name_chinese' => '春卷','description' => 'Crispy vegetable spring rolls (3pc)','price' => 125,'item_code' => 'X3','dietary_tags' => '["vegetarian"]','sort_order' => 3],
            ['category_id' => $sn,'name' => 'Spicy Wontons','name_local' => 'Pikantní wontony','name_chinese' => '红油抄手','description' => 'Pork wontons in chili oil with Sichuan pepper','price' => 165,'item_code' => 'X4','allergen_numbers' => '[1,2,6]','allergen_codes' => '["1a","2","6"]','sort_order' => 4],
            ['category_id' => $sn,'name' => 'Crispy Chicken','name_local' => 'Křupavé kuře','name_chinese' => '盐酥鸡','description' => 'Taiwanese-style popcorn chicken with basil','price' => 165,'item_code' => 'X5','sort_order' => 5],

            // ── Vegetables ──
            ['category_id' => $ve,'name' => 'Stir-Fried Bok Choy','name_local' => 'Restovaný bok choy','name_chinese' => '清炒小白菜','description' => 'Wok-fried baby bok choy with garlic','price' => 125,'item_code' => 'V1','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 1],
            ['category_id' => $ve,'name' => 'Spicy Green Beans','name_local' => 'Pikantní zelené fazolky','name_chinese' => '干煸四季豆','description' => 'Wok-blistered green beans with chili','price' => 135,'item_code' => 'V2','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 2],
            ['category_id' => $ve,'name' => 'Mapo Tofu','name_local' => 'Mapo tofu','name_chinese' => '麻婆豆腐','description' => 'Silken tofu in spicy Sichuan bean paste sauce','price' => 155,'item_code' => 'V3','dietary_tags' => '["vegetarian"]','allergen_numbers' => '[6]','allergen_codes' => '["6"]','sort_order' => 3],

            // ── Sweet ──
            ['category_id' => $sw,'name' => 'Custard Bun','name_local' => 'Knedlíček s pudinkem','name_chinese' => '奶黄包','description' => 'Steamed bun with molten egg custard (3pc)','price' => 145,'is_sweet' => true,'item_code' => 'E1','price_tiers' => '[{"quantity":"3ks","price":145}]','allergen_numbers' => '[1,3,7]','allergen_codes' => '["1a","3","7"]','sort_order' => 1],
            ['category_id' => $sw,'name' => 'Sesame Balls','name_local' => 'Sezamové kuličky','name_chinese' => '芝麻球','description' => 'Deep-fried glutinous rice balls with red bean paste (3pc)','price' => 125,'is_sweet' => true,'item_code' => 'E2','allergen_numbers' => '[5,11]','allergen_codes' => '["5","11"]','sort_order' => 2],
            ['category_id' => $sw,'name' => 'Mango Pudding','name_local' => 'Mangový pudink','name_chinese' => '芒果布丁','description' => 'Creamy mango pudding with fresh fruit','price' => 115,'is_sweet' => true,'item_code' => 'E3','dietary_tags' => '["GF"]','is_gluten_free' => true,'allergen_numbers' => '[7]','allergen_codes' => '["7"]','sort_order' => 3],

            // ── Drinks ──
            ['category_id' => $dr,'name' => 'Jasmine Tea','name_local' => 'Jasmínový čaj','name_chinese' => '茉莉花茶','price' => 55,'item_code' => 'B1','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 1],
            ['category_id' => $dr,'name' => 'Bubble Milk Tea','name_local' => 'Bubble mléčný čaj','name_chinese' => '珍珠奶茶','price' => 95,'item_code' => 'B2','modifiers' => '{"flavor":["Classic","Brown Sugar","Matcha","Taro"]}','allergen_numbers' => '[7]','allergen_codes' => '["7"]','sort_order' => 2],
            ['category_id' => $dr,'name' => 'Tsingtao Beer','name_local' => 'Pivo Tsingtao','name_chinese' => '青岛啤酒','price' => 75,'item_code' => 'B3','sort_order' => 3],
            ['category_id' => $dr,'name' => 'Homemade Lemonade','name_local' => 'Domácí limonáda','name_chinese' => '自制柠檬水','price' => 65,'item_code' => 'B4','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 4],
            ['category_id' => $dr,'name' => 'Plum Juice','name_local' => 'Švestková šťáva','name_chinese' => '酸梅汤','price' => 55,'item_code' => 'B5','dietary_tags' => '["vegan","GF"]','is_gluten_free' => true,'sort_order' => 5],
        ];

        foreach ($items as $item) {
            if (isset($item['modifiers']) && is_string($item['modifiers'])) {
                $item['modifiers'] = json_decode($item['modifiers'], true);
            }
            if (isset($item['allergen_numbers']) && is_string($item['allergen_numbers'])) {
                $item['allergen_numbers'] = json_decode($item['allergen_numbers'], true);
            }
            if (isset($item['allergen_codes']) && is_string($item['allergen_codes'])) {
                $item['allergen_codes'] = json_decode($item['allergen_codes'], true);
            }
            if (isset($item['dietary_tags']) && is_string($item['dietary_tags'])) {
                $item['dietary_tags'] = json_decode($item['dietary_tags'], true);
            }
            if (isset($item['nutritional_highlights']) && is_string($item['nutritional_highlights'])) {
                $item['nutritional_highlights'] = json_decode($item['nutritional_highlights'], true);
            }
            if (isset($item['price_tiers']) && is_string($item['price_tiers'])) {
                $item['price_tiers'] = json_decode($item['price_tiers'], true);
            }
            MenuItem::firstOrCreate(
                ['item_code' => $item['item_code'], 'restaurant_id' => $r->id],
                $item + ['restaurant_id' => $r->id]
            );
        }

        // ── Tables ──
        for ($i = 1; $i <= 12; $i++) {
            RestaurantTable::firstOrCreate(
                ['name' => "T{$i}", 'restaurant_id' => $r->id],
                ['capacity' => $i <= 4 ? 2 : ($i <= 8 ? 4 : 6), 'shape' => $i % 3 === 0 ? 'square' : 'round', 'restaurant_id' => $r->id]
            );
        }

        // ── Settings ──
        foreach ([
            'hero_title' => 'FULALA',
            'hero_subtitle' => 'Old School New Soul',
            'address' => 'Kostečná 121/3, 110 00 Prague 1',
            'hours' => 'Mon–Sun 11:00–22:00',
            'phone' => '+420 123 456 789',
            'email' => 'ahoj@fulala.cz',
            'currency' => 'CZK',
            'tax_rate' => '0',
            'story' => ['sections' => [
                ['title' => 'Where It Began', 'body' => 'FULALA was born in the heart of Prague, where the ancient art of dumpling-making meets the vibrant energy of Old Town. Our founders traveled across Asia, learning from street vendors and family kitchens alike, to bring authentic flavors to the cobblestone streets of Prague.', 'image' => ''],
                ['title' => 'The Craft', 'body' => 'Every dumpling is folded by hand. Every noodle is pulled to order. We source the freshest ingredients daily and prepare everything in our open kitchen, so you can watch the mastery unfold while you wait.', 'image' => ''],
            ]],
            'color_primary' => '#EF4136',
            'color_bg' => '#FCEBDC',
            'color_text' => '#6B3900',
        ] as $key => $value) {
            Setting::firstOrCreate(
                ['key' => $key, 'restaurant_id' => $r->id],
                ['key' => $key, 'value' => $value, 'restaurant_id' => $r->id]
            );
        }

        // ── Users ──
        User::firstOrCreate(
            ['email' => 'admin@fulala.cz'],
            ['name' => 'Fulala Admin', 'email' => 'admin@fulala.cz', 'password' => 'admin123', 'role' => 'owner']
        );
        User::firstOrCreate(
            ['email' => 'staff@fulala.cz'],
            ['name' => 'Staff Member', 'email' => 'staff@fulala.cz', 'password' => 'staff123', 'role' => 'staff']
        );
    }
}
