@extends('layouts.app')

@section('title', __('Our Story'))
@section('content')
<section class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="font-display text-4xl text-center text-fulala-red mb-10">@lang('Our Story')</h1>

    @foreach($content['sections'] as $section)
    <div class="mb-10">
        <h2 class="font-display text-2xl text-fulala-brown mb-4">{{ $section['title'] }}</h2>
        <div class="prose text-fulala-brown/80 leading-relaxed">
            {!! nl2br(e($section['content'])) !!}
        </div>
    </div>
    @endforeach
</section>
@endsection
