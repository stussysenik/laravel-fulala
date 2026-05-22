@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Gallery</h1>
    <button onclick="document.getElementById('uploadForm').classList.toggle('hidden')" class="bg-fulala-red text-white px-4 py-2 rounded-lg text-sm">+ Upload</button>
</div>

<div id="uploadForm" class="hidden bg-white rounded-lg p-6 shadow-sm mb-6">
    <form method="POST" action="/admin/gallery" enctype="multipart/form-data" class="flex gap-3 items-end">
        @csrf
        <input type="file" name="image" accept="image/*" required class="border rounded px-3 py-2 text-sm">
        <input name="title" placeholder="Title" class="border rounded px-3 py-2 text-sm">
        <select name="category" class="border rounded px-3 py-2 text-sm">
            <option value="food">Food</option>
            <option value="interior">Interior</option>
            <option value="team">Team</option>
            <option value="events">Events</option>
        </select>
        <button class="bg-fulala-red text-white px-4 py-2 rounded text-sm">Upload</button>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($items as $item)
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <img src="{{ Storage::url($item->media->path) }}" class="w-full h-40 object-cover">
        <div class="p-3 flex justify-between items-center">
            <div>
                <p class="text-sm font-medium truncate">{{ $item->title ?? 'Untitled' }}</p>
                <p class="text-xs text-gray-400">{{ $item->category }}</p>
            </div>
            <form method="POST" action="/admin/gallery/{{ $item->id }}" onsubmit="return confirm('Delete?')">
                @csrf @method('DELETE')
                <button class="text-xs text-red-500">Del</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
