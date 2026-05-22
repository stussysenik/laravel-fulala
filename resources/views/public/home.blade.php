@extends('layouts.app')

@section('title', 'FULALA')
@section('content')
<section class="min-h-[80vh] flex items-center justify-center bg-gradient-to-b from-fulala-orange to-fulala-cream">
    <div class="text-center px-4">
        <h1 class="font-display text-7xl md:text-9xl text-fulala-red mb-4">{{ $settings['hero_title'] }}</h1>
        <p class="text-xl md:text-2xl text-fulala-brown/70 mb-8">{{ $settings['hero_subtitle'] }}</p>
        <p class="text-fulala-brown/60 max-w-md mx-auto">Fresh noodles, dumplings & snacks in Prague's Old Town.</p>
        <div class="mt-8 flex gap-4 justify-center">
            <a href="/menu" class="px-6 py-3 bg-fulala-red text-white rounded-full font-medium hover:bg-fulala-red/90 transition">@lang('View Menu')</a>
            <a href="/reservations" class="px-6 py-3 border-2 border-fulala-red text-fulala-red rounded-full font-medium hover:bg-fulala-red hover:text-white transition">@lang('Reserve')</a>
        </div>
    </div>
</section>

@if($featured->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 py-16">
    <h2 class="font-display text-3xl text-center text-fulala-red mb-8">@lang('Gallery')</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($featured->take(4) as $item)
            <img src="{{ Storage::url($item->media->path) }}" alt="{{ $item->title }}" class="rounded-lg w-full h-48 object-cover">
        @endforeach
    </div>
</section>
@endif
@endsection
