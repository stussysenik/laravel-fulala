@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Settings</h1>

<form method="POST" action="/admin/settings" class="bg-white rounded-lg p-6 shadow-sm space-y-4 max-w-2xl">
    @csrf @method('PUT')

    <h2 class="font-semibold text-lg border-b pb-2">Branding</h2>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Hero Title</label>
            <input name="hero_title" value="{{ $settings['hero_title'] ?? 'FULALA' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Hero Subtitle</label>
            <input name="hero_subtitle" value="{{ $settings['hero_subtitle'] ?? 'Old School New Soul' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
    </div>

    <h2 class="font-semibold text-lg border-b pb-2">Restaurant Info</h2>
    <div class="grid grid-cols-2 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Address</label>
            <input name="address" value="{{ $settings['address'] ?? '' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Hours</label>
            <input name="hours" value="{{ $settings['hours'] ?? '' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Phone</label>
            <input name="phone" value="{{ $settings['phone'] ?? '' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input name="email" value="{{ $settings['email'] ?? '' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
    </div>

    <h2 class="font-semibold text-lg border-b pb-2">Colors</h2>
    <div class="grid grid-cols-3 gap-3">
        <div>
            <label class="block text-sm font-medium mb-1">Primary</label>
            <input name="color_primary" value="{{ $settings['color_primary'] ?? '#EF4136' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Background</label>
            <input name="color_bg" value="{{ $settings['color_bg'] ?? '#FCEBDC' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Text</label>
            <input name="color_text" value="{{ $settings['color_text'] ?? '#6B3900' }}" class="w-full border rounded px-3 py-2 text-sm">
        </div>
    </div>

    <h2 class="font-semibold text-lg border-b pb-2">Exports</h2>
    <div class="flex gap-4">
        <a href="/export/menu.pdf" class="text-sm bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded transition">Download Menu PDF</a>
        <a href="/export/menu.csv" class="text-sm bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded transition">Export Menu CSV</a>
        <a href="/export/orders.csv" class="text-sm bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded transition">Export Orders CSV</a>
    </div>

    <button class="bg-fulala-red text-white px-6 py-2 rounded-lg font-medium">Save Settings</button>
</form>
@endsection
