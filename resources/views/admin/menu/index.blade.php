@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Menu</h1>
    <button onclick="document.getElementById('addItemForm').classList.toggle('hidden')" class="bg-fulala-red text-white px-4 py-2 rounded-lg text-sm font-medium">+ Add Item</button>
</div>

{{-- Add Item Form --}}
<div id="addItemForm" class="hidden bg-white rounded-lg p-6 shadow-sm mb-6">
    <form method="POST" action="/admin/menu" class="space-y-3">
        @csrf
        <div class="grid grid-cols-2 gap-3">
            <input name="name" placeholder="Name (EN)" required class="border rounded px-3 py-2 text-sm">
            <input name="name_local" placeholder="Name (CZ)" class="border rounded px-3 py-2 text-sm">
            <input name="name_chinese" placeholder="Name (中文)" class="border rounded px-3 py-2 text-sm">
            <input name="price" type="number" placeholder="Price (CZK)" required class="border rounded px-3 py-2 text-sm">
            <input name="item_code" placeholder="Code (S1, F2...)" class="border rounded px-3 py-2 text-sm">
            <select name="category_id" required class="border rounded px-3 py-2 text-sm">
                <option value="">Select Category</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                @endforeach
            </select>
            <input name="sort_order" type="number" placeholder="Sort Order" value="0" class="border rounded px-3 py-2 text-sm">
        </div>
        <textarea name="description" placeholder="Description" rows="2" class="w-full border rounded px-3 py-2 text-sm"></textarea>
        <button class="bg-fulala-red text-white px-4 py-2 rounded text-sm">Save</button>
    </form>
</div>

{{-- Categories + Items --}}
@foreach($categories as $category)
<div class="bg-white rounded-lg shadow-sm mb-4 overflow-hidden">
    <div class="px-4 py-3 bg-fulala-orange/30 flex justify-between items-center">
        <h2 class="font-semibold">{{ $category->name_local ?? $category->name }} <span class="text-xs text-gray-500">({{ $category->slug }})</span></h2>
    </div>
    <div class="divide-y">
        @foreach($category->menuItems as $item)
        <div class="px-4 py-3 flex items-center justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2">
                    <span class="font-medium truncate">{{ $item->name }}</span>
                    @if($item->name_local) <span class="text-xs text-gray-400">{{ $item->name_local }}</span> @endif
                    @if(!$item->is_available) <span class="text-xs bg-red-100 text-red-600 px-1.5 py-0.5 rounded">Hidden</span> @endif
                </div>
                <span class="text-sm text-gray-500">{{ $item->price }} Kč</span>
            </div>
            <div class="flex gap-2 shrink-0">
                <form method="POST" action="/admin/menu/{{ $item->id }}/toggle">
                    @csrf @method('PATCH')
                    <button class="text-xs px-2 py-1 rounded border {{ $item->is_available ? 'border-green-300 text-green-600' : 'border-red-300 text-red-600' }}">
                        {{ $item->is_available ? 'Visible' : 'Hidden' }}
                    </button>
                </form>
                <form method="POST" action="/admin/menu/{{ $item->id }}" onsubmit="return confirm('Delete?')">
                    @csrf @method('DELETE')
                    <button class="text-xs px-2 py-1 rounded border border-red-300 text-red-600">Del</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
