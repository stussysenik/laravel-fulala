<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Restaurant extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'brand' => 'array',
            'location' => 'array',
        ];
    }

    public function categories(): HasMany { return $this->hasMany(Category::class); }
    public function menuItems(): HasMany { return $this->hasMany(MenuItem::class); }
    public function orders(): HasMany { return $this->hasMany(Order::class); }
    public function tables(): HasMany { return $this->hasMany(RestaurantTable::class); }
    public function reservations(): HasMany { return $this->hasMany(Reservation::class); }

    /** Spawn a new restaurant from template in ~2 lines of code */
    public static function factory(string $slug, string $name): self
    {
        return static::create([
            'slug' => $slug,
            'name' => $name,
            'brand' => [
                'color_primary' => '#EF4136',
                'color_bg' => '#FCEBDC',
                'color_text' => '#6B3900',
                'font_display' => 'Chewy',
                'font_body' => 'Outfit',
            ],
            'location' => [
                'address' => 'TBD',
                'hours' => 'Mon–Sun 11:00–22:00',
            ],
        ]);
    }
}
