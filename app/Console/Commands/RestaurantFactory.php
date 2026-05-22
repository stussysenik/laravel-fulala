<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Console\Command;

class RestaurantFactory extends Command
{
    protected $signature = 'fulala:new {slug} {name} {--admin-email=} {--admin-pass=}';
    protected $description = 'Spawn a new restaurant instance';

    public function handle(): int
    {
        $slug = $this->argument('slug');
        $name = $this->argument('name');

        $restaurant = Restaurant::factory($slug, $name);
        $this->info("✓ Restaurant '{$name}' created (slug: {$slug})");

        // Bootstrap with default categories
        $defaults = [
            ['name' => 'Steamed Dumplings', 'name_local' => 'Plněné knedlíčky', 'slug' => "{$slug}-dumplings", 'sort_order' => 1],
            ['name' => 'Noodle Soups', 'name_local' => 'Polévky s nudlemi', 'slug' => "{$slug}-noodles", 'sort_order' => 2],
            ['name' => 'Snacks', 'name_local' => 'Přesnídávky', 'slug' => "{$slug}-snacks", 'sort_order' => 3],
            ['name' => 'Drinks', 'name_local' => 'Nápoje', 'slug' => "{$slug}-drinks", 'sort_order' => 4],
        ];

        foreach ($defaults as $cat) {
            $restaurant->categories()->create($cat);
        }
        $this->info('✓ Default categories bootstrapped');

        // Create admin user
        $email = $this->option('admin-email') ?? "admin@{$slug}.cz";
        $pass = $this->option('admin-pass') ?? 'admin123';

        User::create([
            'name' => "{$name} Admin",
            'email' => $email,
            'password' => $pass,
            'role' => 'owner',
        ]);
        $this->info("✓ Admin user: {$email} / {$pass}");

        $this->newLine();
        $this->info("Ready! Visit /{$slug}");

        return self::SUCCESS;
    }
}
