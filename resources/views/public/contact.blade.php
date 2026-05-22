@extends('layouts.app')

@section('title', __('Contact'))
@section('content')
<section class="max-w-3xl mx-auto px-4 py-12 text-center">
    <h1 class="font-display text-4xl text-fulala-red mb-6">@lang('Contact')</h1>
    <p class="text-xl mb-2">Kostečná 121/3, Prague 1</p>
    <p class="text-fulala-brown/70 mb-8">Mon–Sun 11:00–22:00</p>
    <div class="space-y-2 text-lg">
        <p>ahoj@fulala.cz</p>
        <p>+420 123 456 789</p>
    </div>
</section>
@endsection
