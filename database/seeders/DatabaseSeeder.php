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
            ['name' => 'FULALA', 'brand' => ['color_primary' => '#EF4136', 'color_bg' => '#FCEBDC', 'color_text' => '#6B3900', 'font_display' => 'Chewy', 'font_body' => 'Outfit'], 'location' => ['address' => 'Kostečná 121/3, 110 00 Prague 1', 'hours' => 'Mon–Sun 11:00–22:00', 'phone' => '+420 123 456 789', 'email' => 'ahoj@fulala.cz']]
        );

        // ─── Categories ───
        $cats = [
            ['name' => 'Dumplings', 'name_local' => 'Knedlíčky', 'name_chinese' => '饺子', 'slug' => 'dumplings', 'sort_order' => 1],
            ['name' => 'Noodles', 'name_local' => 'Nudle', 'name_chinese' => '面条', 'slug' => 'noodles', 'sort_order' => 2],
            ['name' => 'Broth', 'name_local' => 'Vývar', 'name_chinese' => '汤', 'slug' => 'broth', 'sort_order' => 3],
            ['name' => 'Noodle style', 'name_local' => 'Styl nudlí', 'name_chinese' => '面条种类', 'slug' => 'noodle-style', 'sort_order' => 4],
            ['name' => 'Rice', 'name_local' => 'Rýže', 'name_chinese' => '饭类', 'slug' => 'rice', 'sort_order' => 5],
            ['name' => 'Sides', 'name_local' => 'Přílohy', 'name_chinese' => '小菜', 'slug' => 'sides', 'sort_order' => 6],
            ['name' => 'To-go', 'name_local' => 'S sebou', 'name_chinese' => '外卖', 'slug' => 'to-go', 'sort_order' => 7],
            ['name' => 'Dessert', 'name_local' => 'Dezerty', 'name_chinese' => '甜点', 'slug' => 'dessert', 'sort_order' => 8],
            ['name' => 'Extra', 'name_local' => 'Extra', 'name_chinese' => '额外', 'slug' => 'extra', 'sort_order' => 9],
            ['name' => 'Soft drinks', 'name_local' => 'Nealko', 'name_chinese' => '软饮', 'slug' => 'soft-drinks', 'sort_order' => 10],
            ['name' => 'Fruit juices', 'name_local' => 'Džusy', 'name_chinese' => '果汁', 'slug' => 'fruit-juices', 'sort_order' => 11],
            ['name' => 'Fruit shakes', 'name_local' => 'Ovocné koktejly', 'name_chinese' => '果昔', 'slug' => 'fruit-shakes', 'sort_order' => 12],
            ['name' => 'Coffee', 'name_local' => 'Káva', 'name_chinese' => '咖啡', 'slug' => 'coffee', 'sort_order' => 13],
            ['name' => 'Water', 'name_local' => 'Voda', 'name_chinese' => '水', 'slug' => 'water', 'sort_order' => 14],
            ['name' => 'Lemonade', 'name_local' => 'Limonáda', 'name_chinese' => '柠檬水', 'slug' => 'lemonade', 'sort_order' => 15],
            ['name' => 'Beer', 'name_local' => 'Pivo', 'name_chinese' => '啤酒', 'slug' => 'beer', 'sort_order' => 16],
            ['name' => 'Chef Specialties', 'name_local' => 'Speciality šéfkuchaře', 'name_chinese' => '特色菜', 'slug' => 'chef-specialties', 'sort_order' => 17],
        ];

        foreach ($cats as $cat) {
            Category::firstOrCreate(['slug' => $cat['slug'], 'restaurant_id' => $r->id], $cat + ['restaurant_id' => $r->id]);
        }

        $c = fn($slug) => Category::where('slug', $slug)->first()->id;

        $items = [
            // Dumplings
            ['category_id' => $c('dumplings'), 'name' => 'Chicken-cheese', 'name_chinese' => '老外菠菜', 'price' => 165, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'description' => 'A unique blend of chicken and cheese.', 'item_code' => 'D1', 'sort_order' => 1],
            ['category_id' => $c('dumplings'), 'name' => 'Beef', 'name_chinese' => '牛肉', 'price' => 175, 'image_url' => 'https://images.unsplash.com/photo-1564834724105-9e8b673c6218?auto=format&fit=crop&w=400&q=80', 'description' => 'Classic juicy beef dumplings.', 'item_code' => 'D2', 'is_featured' => true, 'sort_order' => 2],
            ['category_id' => $c('dumplings'), 'name' => 'Pork', 'name_chinese' => '猪肉', 'price' => 155, 'image_url' => 'https://images.unsplash.com/photo-1525351484163-e52920981828?auto=format&fit=crop&w=400&q=80', 'description' => 'Traditional pork dumplings.', 'item_code' => 'D3', 'sort_order' => 3],
            ['category_id' => $c('dumplings'), 'name' => 'Fish', 'name_chinese' => '鱼肉', 'price' => 185, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'description' => 'Delicate fish filled dumplings.', 'item_code' => 'D4', 'sort_order' => 4],
            ['category_id' => $c('dumplings'), 'name' => 'Cucumber egg', 'name_chinese' => '黄瓜鸡蛋', 'price' => 145, 'image_url' => 'https://images.unsplash.com/photo-1564834724105-9e8b673c6218?auto=format&fit=crop&w=400&q=80', 'description' => 'Refreshing cucumber and egg dumplings.', 'item_code' => 'D5', 'is_gluten_free' => true, 'dietary_tags' => '["vegetarian"]', 'sort_order' => 5],
            ['category_id' => $c('dumplings'), 'name' => 'Vegetarian', 'name_chinese' => '素材', 'price' => 145, 'image_url' => 'https://images.unsplash.com/photo-1525351484163-e52920981828?auto=format&fit=crop&w=400&q=80', 'description' => 'Mixed seasonal vegetable dumplings.', 'item_code' => 'D6', 'dietary_tags' => '["vegan"]', 'sort_order' => 6],
            
            // Noodles
            ['category_id' => $c('noodles'), 'name' => 'Beef noodles', 'name_chinese' => '牛腩牛肉面', 'price' => 225, 'image_url' => 'https://images.unsplash.com/photo-1585032226651-728b49e2dc11?auto=format&fit=crop&w=400&q=80', 'description' => 'Tender beef brisket in hearty broth.', 'item_code' => 'N1', 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => $c('noodles'), 'name' => 'Chicken diced peppers noodles', 'name_chinese' => '鸡丁面', 'price' => 195, 'image_url' => 'https://images.unsplash.com/photo-1555126634-15024765d1d6?auto=format&fit=crop&w=400&q=80', 'description' => 'Spicy diced chicken with fresh noodles.', 'item_code' => 'N2', 'sort_order' => 2],
            ['category_id' => $c('noodles'), 'name' => 'Eggplant noodles', 'name_chinese' => '茄子面', 'price' => 175, 'image_url' => 'https://images.unsplash.com/photo-1585032226651-728b49e2dc11?auto=format&fit=crop&w=400&q=80', 'description' => 'Savory eggplant mixed with noodles.', 'item_code' => 'N3', 'dietary_tags' => '["vegetarian"]', 'sort_order' => 3],

            // Broth
            ['category_id' => $c('broth'), 'name' => 'Beef broth', 'name_chinese' => '牛汤', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=400&q=80', 'item_code' => 'BR1', 'sort_order' => 1],
            ['category_id' => $c('broth'), 'name' => 'Chicken broth', 'name_chinese' => '鸡汤', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=400&q=80', 'item_code' => 'BR2', 'sort_order' => 2],
            ['category_id' => $c('broth'), 'name' => 'Vegetarian broth', 'name_chinese' => '菜汤', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1604908176997-125f25cc6f3d?auto=format&fit=crop&w=400&q=80', 'item_code' => 'BR3', 'dietary_tags' => '["vegan"]', 'sort_order' => 3],

            // Rice
            ['category_id' => $c('rice'), 'name' => 'Taiwanese rice', 'name_chinese' => '台湾饭', 'price' => 185, 'image_url' => 'https://images.unsplash.com/photo-1525755669909-66c3a59df336?auto=format&fit=crop&w=400&q=80', 'item_code' => 'R1', 'sort_order' => 1],
            ['category_id' => $c('rice'), 'name' => 'Kung pao chicken', 'name_chinese' => '公保鸡丁饭', 'price' => 195, 'image_url' => 'https://images.unsplash.com/photo-1525755669909-66c3a59df336?auto=format&fit=crop&w=400&q=80', 'item_code' => 'R2', 'sort_order' => 2],
            ['category_id' => $c('rice'), 'name' => 'Orange chicken', 'name_chinese' => '橙花鸡', 'price' => 195, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'R3', 'sort_order' => 3],

            // Noodle style
            ['category_id' => $c('noodle-style'), 'name' => 'Tossed', 'name_chinese' => '炒', 'price' => 0, 'item_code' => 'NS1', 'sort_order' => 1],
            ['category_id' => $c('noodle-style'), 'name' => 'Rice', 'name_chinese' => '粉丝', 'price' => 0, 'item_code' => 'NS2', 'sort_order' => 2],
            ['category_id' => $c('noodle-style'), 'name' => 'Broth', 'name_chinese' => '汤', 'price' => 0, 'item_code' => 'NS3', 'sort_order' => 3],

            // Sides
            ['category_id' => $c('sides'), 'name' => 'Kimchi', 'name_chinese' => '黄金泡菜', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1585032226651-728b49e2dc11?auto=format&fit=crop&w=400&q=80', 'item_code' => 'S1', 'sort_order' => 1],
            ['category_id' => $c('sides'), 'name' => 'Sichuan salad', 'name_chinese' => '四川泡菜', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1555126634-15024765d1d6?auto=format&fit=crop&w=400&q=80', 'item_code' => 'S2', 'sort_order' => 2],
            ['category_id' => $c('sides'), 'name' => 'Mala tofu', 'name_chinese' => '麻婆豆腐', 'price' => 115, 'image_url' => 'https://images.unsplash.com/photo-1555126634-15024765d1d6?auto=format&fit=crop&w=400&q=80', 'item_code' => 'S3', 'sort_order' => 3],
            ['category_id' => $c('sides'), 'name' => 'Scalion pancake', 'name_chinese' => '葱油饼', 'price' => 95, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'S4', 'sort_order' => 4],

            // To-go
            ['category_id' => $c('to-go'), 'name' => 'Chinese hamburger', 'name_chinese' => '肉夹馍', 'price' => 135, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'T1', 'sort_order' => 1],
            ['category_id' => $c('to-go'), 'name' => 'Meat buns', 'name_chinese' => '包子（咸的）', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'T2', 'sort_order' => 2],
            ['category_id' => $c('to-go'), 'name' => 'Bean paste buns', 'name_chinese' => '豆沙包', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'T3', 'is_sweet' => true, 'sort_order' => 3],
            ['category_id' => $c('to-go'), 'name' => 'Milk-butter buns', 'name_chinese' => '奶黄包', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'T4', 'is_sweet' => true, 'sort_order' => 4],

            // Dessert
            ['category_id' => $c('dessert'), 'name' => 'Chilli ice-cream', 'name_chinese' => '辣椒冰激淋', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1563805042-7684c8a9e9ce?auto=format&fit=crop&w=400&q=80', 'item_code' => 'DE1', 'is_sweet' => true, 'sort_order' => 1],
            ['category_id' => $c('dessert'), 'name' => 'Egg tart', 'name_chinese' => '蛋挞', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'DE2', 'is_sweet' => true, 'sort_order' => 2],
            ['category_id' => $c('dessert'), 'name' => 'Fruit salad', 'name_chinese' => '水果沙拉', 'price' => 105, 'image_url' => 'https://images.unsplash.com/photo-1564834724105-9e8b673c6218?auto=format&fit=crop&w=400&q=80', 'item_code' => 'DE3', 'is_sweet' => true, 'sort_order' => 3],
            ['category_id' => $c('dessert'), 'name' => 'Fried banana', 'name_chinese' => '煎香蕉', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'DE4', 'is_sweet' => true, 'sort_order' => 4],

            // Extra
            ['category_id' => $c('extra'), 'name' => 'Fried twigs', 'name_chinese' => '油条', 'price' => 45, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'item_code' => 'EX1', 'sort_order' => 1],
            ['category_id' => $c('extra'), 'name' => 'Breakfast soy milk', 'name_chinese' => '豆浆', 'price' => 55, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'EX2', 'sort_order' => 2],
            ['category_id' => $c('extra'), 'name' => 'Pineapple-pork buns', 'name_chinese' => '菠萝包', 'price' => 95, 'image_url' => 'https://images.unsplash.com/photo-1496116218417-18f121b6a7a5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'EX3', 'sort_order' => 3],

            // Soft drinks
            ['category_id' => $c('soft-drinks'), 'name' => 'Coca Cola/Zero', 'name_chinese' => '可口可乐', 'price' => 55, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'SD1', 'sort_order' => 1],
            ['category_id' => $c('soft-drinks'), 'name' => 'Iced tea', 'name_chinese' => '冰茶', 'price' => 55, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'SD2', 'sort_order' => 2],
            ['category_id' => $c('soft-drinks'), 'name' => 'Kofola', 'name_chinese' => '捷克可乐', 'price' => 45, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'SD3', 'sort_order' => 3],

            // Fruit juices
            ['category_id' => $c('fruit-juices'), 'name' => 'Apple juice', 'name_chinese' => '苹果汁', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FJ1', 'sort_order' => 1],
            ['category_id' => $c('fruit-juices'), 'name' => 'Orange juice', 'name_chinese' => '橙汁', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FJ2', 'sort_order' => 2],
            ['category_id' => $c('fruit-juices'), 'name' => 'Multi-vitamin juice', 'name_chinese' => '维塔米汁', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FJ3', 'sort_order' => 3],
            ['category_id' => $c('fruit-juices'), 'name' => 'Watermelon juice', 'name_chinese' => '西瓜汁', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FJ4', 'sort_order' => 4],

            // Fruit shakes
            ['category_id' => $c('fruit-shakes'), 'name' => 'Blueberry shakes', 'price' => 95, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FS1', 'sort_order' => 1],
            ['category_id' => $c('fruit-shakes'), 'name' => 'Vanilla shakes', 'price' => 95, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FS2', 'sort_order' => 2],
            ['category_id' => $c('fruit-shakes'), 'name' => 'Chocolate shakes', 'price' => 95, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'FS3', 'sort_order' => 3],

            // Coffee
            ['category_id' => $c('coffee'), 'name' => 'Espresso', 'name_chinese' => '咖啡一', 'price' => 55, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'C1', 'sort_order' => 1],
            ['category_id' => $c('coffee'), 'name' => 'Latte', 'name_chinese' => '拿铁', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'C2', 'sort_order' => 2],

            // Water
            ['category_id' => $c('water'), 'name' => 'Still water', 'name_chinese' => '水', 'price' => 45, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'W1', 'sort_order' => 1],
            ['category_id' => $c('water'), 'name' => 'Sparkling water', 'name_chinese' => '汽水', 'price' => 45, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'W2', 'sort_order' => 2],
            ['category_id' => $c('water'), 'name' => '1 L', 'name_chinese' => '一升', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'W3', 'sort_order' => 3],

            // Lemonade
            ['category_id' => $c('lemonade'), 'name' => 'Passion-fruit mango', 'name_chinese' => '百香果芒果', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'L1', 'sort_order' => 1],
            ['category_id' => $c('lemonade'), 'name' => 'Cherry-raspberry', 'name_chinese' => '樱桃野梅', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'L2', 'sort_order' => 2],
            ['category_id' => $c('lemonade'), 'name' => 'Lychee', 'name_chinese' => '李汁汁', 'price' => 85, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'L3', 'sort_order' => 3],
            ['category_id' => $c('lemonade'), 'name' => 'Lemonade', 'name_chinese' => '柠檬汁', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'L4', 'sort_order' => 4],

            // Beer
            ['category_id' => $c('beer'), 'name' => 'Hostivar', 'name_chinese' => '啤酒', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'B1', 'sort_order' => 1],
            ['category_id' => $c('beer'), 'name' => 'Pilsner Urqell', 'name_chinese' => '皮而生', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'B2', 'sort_order' => 2],
            ['category_id' => $c('beer'), 'name' => 'Heineken', 'name_chinese' => '国际啤酒', 'price' => 65, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'B3', 'sort_order' => 3],
            ['category_id' => $c('beer'), 'name' => 'Qing Tao', 'name_chinese' => '青岛', 'price' => 75, 'image_url' => 'https://images.unsplash.com/photo-1600615560935-71701382dfa5?auto=format&fit=crop&w=400&q=80', 'item_code' => 'B4', 'sort_order' => 4],

            // Chef Specialties
            ['category_id' => $c('chef-specialties'), 'name' => 'Coca Cola Chicken', 'name_chinese' => '可乐鸡翅', 'price' => 215, 'image_url' => 'https://images.unsplash.com/photo-1525755669909-66c3a59df336?auto=format&fit=crop&w=400&q=80', 'description' => 'Tender chicken wings glazed in a rich, sweet, and savory Coca Cola reduction. A modern classic.', 'item_code' => 'CS1', 'is_featured' => true, 'sort_order' => 1],
            ['category_id' => $c('chef-specialties'), 'name' => 'BBQ Pork Rice', 'name_chinese' => '叉烧饭', 'price' => 195, 'image_url' => 'https://images.unsplash.com/photo-1552611052-33e04de081de?auto=format&fit=crop&w=400&q=80', 'description' => 'Char Siu style roasted pork belly sliced over fragrant steamed rice with a honey soy glaze.', 'item_code' => 'CS2', 'is_featured' => true, 'sort_order' => 2],
            ['category_id' => $c('chef-specialties'), 'name' => 'Peking Duck', 'name_chinese' => '北京烤鸭', 'price' => 450, 'image_url' => 'https://images.unsplash.com/photo-1541696432-8bb065efcd59?auto=format&fit=crop&w=400&q=80', 'description' => 'Authentic slow-roasted duck with crispy skin, served with thin pancakes, hoisin sauce, and cucumber.', 'item_code' => 'CS3', 'is_featured' => true, 'sort_order' => 3],
        ];

        foreach ($items as $item) {
            if (isset($item['dietary_tags'])) {
                $item['dietary_tags'] = json_decode($item['dietary_tags'], true);
            }
            MenuItem::firstOrCreate(
                ['item_code' => $item['item_code'], 'restaurant_id' => $r->id],
                $item + ['restaurant_id' => $r->id]
            );
        }

        // ── Tables ──
        for ($i = 1; $i <= 12; $i++) {
            $t = RestaurantTable::firstOrCreate(
                ['name' => "T{$i}", 'restaurant_id' => $r->id],
                ['capacity' => $i <= 4 ? 2 : ($i <= 8 ? 4 : 6), 'shape' => $i % 3 === 0 ? 'square' : 'round', 'restaurant_id' => $r->id]
            );
            
            // Create a QR Code for each table automatically if it doesn't exist
            \App\Models\QrCode::firstOrCreate(
                ['code' => "T{$i}-QR"],
                [
                    'type' => 'table_order',
                    'table_id' => $t->id,
                    'url' => '/order/T' . $i . '-QR',
                    'is_active' => true,
                    'restaurant_id' => $r->id,
                ]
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
