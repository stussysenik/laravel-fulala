@extends('layouts.app')

@section('title', __('Reservations'))
@section('content')
<section class="max-w-lg mx-auto px-4 py-12">
    <h1 class="font-display text-4xl text-center text-fulala-red mb-8">@lang('Make a Reservation')</h1>

    <form method="POST" action="/reservations" class="bg-white rounded-xl p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">@lang('Name')</label>
            <input type="text" name="guest_name" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">@lang('Phone')</label>
            <input type="tel" name="phone" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">@lang('Email')</label>
            <input type="email" name="email" class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">@lang('Party Size')</label>
                <input type="number" name="party_size" min="1" max="50" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">@lang('Date')</label>
                <input type="date" name="date" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">@lang('Time')</label>
            <input type="time" name="time_slot" required class="w-full border border-gray-300 rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">@lang('Notes')</label>
            <textarea name="notes" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2"></textarea>
        </div>
        <button type="submit" class="w-full bg-fulala-red text-white py-3 rounded-lg font-medium hover:bg-fulala-red/90 transition">
            @lang('Reserve')
        </button>
    </form>
</section>
@endsection
