@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Floor Plans</h1>
    <button onclick="document.getElementById('addFloorPlan').classList.toggle('hidden')" class="bg-fulala-red text-white px-4 py-2 rounded-lg text-sm">+ New Floor Plan</button>
</div>

<div id="addFloorPlan" class="hidden bg-white rounded-lg p-6 shadow-sm mb-6">
    <form method="POST" action="/admin/floor-plans" class="flex gap-3 items-end">
        @csrf
        <input name="name" placeholder="Floor name" required class="border rounded px-3 py-2 text-sm">
        <input name="width" type="number" placeholder="Width" value="1200" class="border rounded px-3 py-2 text-sm w-24">
        <input name="height" type="number" placeholder="Height" value="800" class="border rounded px-3 py-2 text-sm w-24">
        <button class="bg-fulala-red text-white px-4 py-2 rounded text-sm">Create</button>
    </form>
</div>

@foreach($floorPlans as $plan)
<div class="bg-white rounded-lg shadow-sm mb-4 p-4">
    <h2 class="font-semibold mb-2">{{ $plan->name }} <span class="text-xs text-gray-400">({{ $plan->width }}×{{ $plan->height }})</span></h2>
    <div class="relative border border-dashed border-gray-300 rounded bg-gray-50" style="width:100%; height:300px;">
        @foreach($plan->tables as $table)
        <div class="absolute bg-white border-2 border-fulala-red rounded-lg flex items-center justify-center text-xs font-medium cursor-move shadow-sm"
             style="left:{{ $table->position['x'] ?? 50 }}px; top:{{ $table->position['y'] ?? 50 }}px;
                    width:{{ $table->position['width'] ?? 80 }}px; height:{{ $table->position['height'] ?? 60 }}px;">
            {{ $table->name }}
        </div>
        @endforeach
    </div>
</div>
@endforeach
@endsection
