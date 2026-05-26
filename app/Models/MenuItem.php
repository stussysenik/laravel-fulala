<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'is_sweet' => 'boolean',
            'is_gluten_free' => 'boolean',
            'price_tiers' => 'array',
            'allergen_numbers' => 'array',
            'allergen_codes' => 'array',
            'allergen_details' => 'array',
            'dietary_tags' => 'array',
            'nutritional_highlights' => 'array',
            'modifiers' => 'array',
            'drink_options' => 'array',
            'last_modified_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function broadcastPayload(): array
    {
        return [
            'i' => $this->id,
            'n' => $this->name,
            'l' => $this->name_local,
            'c' => $this->name_chinese,
            'p' => $this->price,
            'a' => $this->is_available,
            't' => $this->price_tiers,
            'g' => $this->is_gluten_free,
            's' => $this->is_sweet,
            'f' => $this->is_featured,
            'd' => $this->dietary_tags,
            'u' => $this->image_url,
            'ac' => $this->allergen_codes,
            'q' => $this->quantity,
            'ic' => $this->item_code,
            'm' => $this->last_modified_at?->timestamp,
        ];
    }
}
