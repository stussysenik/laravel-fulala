@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Tables</h1>
    <button onclick="document.getElementById('addTableForm').classList.toggle('hidden')" class="bg-fulala-red text-white px-4 py-2 rounded-lg text-sm">+ Add Table</button>
</div>

<div id="addTableForm" class="hidden bg-white rounded-lg p-6 shadow-sm mb-6">
    <form method="POST" action="/admin/tables" class="flex gap-3 items-end">
        @csrf
        <input name="name" placeholder="Table name" required class="border rounded px-3 py-2 text-sm">
        <input name="capacity" type="number" placeholder="Capacity" required class="border rounded px-3 py-2 text-sm w-24">
        <select name="shape" class="border rounded px-3 py-2 text-sm">
            <option value="round">Round</option>
            <option value="square">Square</option>
            <option value="rectangle">Rectangle</option>
        </select>
        <select name="floor_plan_id" class="border rounded px-3 py-2 text-sm">
            <option value="">No Floor Plan</option>
            @foreach($floorPlans as $fp)
                <option value="{{ $fp->id }}">{{ $fp->name }}</option>
            @endforeach
        </select>
        <button class="bg-fulala-red text-white px-4 py-2 rounded text-sm">Save</button>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($tables as $table)
    <div class="bg-white rounded-lg p-4 shadow-sm border-l-4
        {{ match($table->status) {
            'available' => 'border-green-400',
            'occupied' => 'border-red-400',
            'reserved' => 'border-yellow-400',
            default => 'border-gray-300'
        } }}">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="font-semibold">{{ $table->name }}</h3>
                <p class="text-xs text-gray-500">{{ $table->capacity }} seats · {{ $table->shape }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $table->floorPlan?->name ?? 'No floor' }}</p>
            </div>
            <span class="text-xs px-2 py-0.5 rounded {{ $table->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                {{ $table->status }}
            </span>
        </div>
    </div>
    @endforeach
</div>
@endsection
