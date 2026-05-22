@extends('layouts.app')

@section('title', __('Gallery'))
@section('content')
<section class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="font-display text-4xl text-center text-fulala-red mb-10">@lang('Gallery')</h1>

    @foreach($items as $category => $galleryItems)
    <div class="mb-10">
        <h2 class="font-display text-2xl text-fulala-brown mb-4 capitalize">{{ $category }}</h2>
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($galleryItems as $item)
            <div class="relative group">
                <img src="{{ Storage::url($item->media->path) }}" alt="{{ $item->title }}" class="rounded-lg w-full h-56 object-cover">
                @if($item->title)
                    <p class="mt-2 text-sm text-center text-fulala-brown/70">{{ $item->title }}</p>
                @endif
            </div>
            @endforeach
        </div>
    </div>
    @endforeach
</section>
@endsection
