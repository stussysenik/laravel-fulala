@extends('layouts.app')

@section('title', __('Menu'))
@section('content')
<section class="max-w-4xl mx-auto px-4 py-12">
    <h1 class="font-display text-4xl text-center text-fulala-red mb-10">@lang('Our Menu')</h1>

    @foreach($categories as $category)
    <div class="mb-10">
        <h2 class="font-display text-2xl text-fulala-brown border-b-2 border-fulala-orange pb-2 mb-4">
            {{ $category->name_local ?? $category->name }}
        </h2>
        @if($category->subtitle)
            <p class="text-sm text-fulala-brown/60 mb-4">{{ $category->subtitle }}</p>
        @endif
        <div class="space-y-3">
            @foreach($category->menuItems as $item)
            <div class="flex justify-between items-center bg-white rounded-lg p-4 shadow-sm {{ $item->is_featured ? 'ring-2 ring-fulala-red/20' : '' }}">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="font-semibold">{{ $item->name_local ?? $item->name }}</span>
                        @if($item->name_chinese)
                            <span class="text-sm text-fulala-brown/50">{{ $item->name_chinese }}</span>
                        @endif
                        @if($item->is_featured)
                            <span class="text-xs bg-fulala-red text-white px-2 py-0.5 rounded">★</span>
                        @endif
                        @if($item->is_gluten_free)
                            <span class="text-xs bg-green-100 text-green-700 px-2 py-0.5 rounded">GF</span>
                        @endif
                    </div>
                    @if($item->description)
                        <p class="text-sm text-fulala-brown/60 mt-1">{{ $item->description }}</p>
                    @endif
                    @if($item->price_tiers)
                        <div class="flex gap-3 mt-2 text-sm">
                            @foreach($item->price_tiers as $tier)
                                <span class="bg-fulala-orange px-2 py-0.5 rounded">{{ $tier['quantity'] }}: {{ $tier['price'] }} Kč</span>
                            @endforeach
                        </div>
                    @endif
                    @if($item->allergen_codes)
                        <p class="text-xs text-fulala-brown/40 mt-1">Allergens: {{ implode(', ', $item->allergen_codes) }}</p>
                    @endif
                </div>
                <div class="text-right shrink-0">
                    <span class="text-lg font-bold text-fulala-red">{{ $item->price }} Kč</span>
                    @if($item->quantity)
                        <p class="text-xs text-fulala-brown/50">{{ $item->quantity }}</p>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</section>
@endsection
