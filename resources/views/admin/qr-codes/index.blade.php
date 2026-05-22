@extends('layouts.admin')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">QR Codes</h1>
    <button onclick="document.getElementById('genQr').classList.toggle('hidden')" class="bg-fulala-red text-white px-4 py-2 rounded-lg text-sm">+ Generate QR</button>
</div>

<div id="genQr" class="hidden bg-white rounded-lg p-6 shadow-sm mb-6">
    <form method="POST" action="/admin/qr-codes" class="flex gap-3 items-end">
        @csrf
        <select name="type" class="border rounded px-3 py-2 text-sm">
            <option value="table_order">Table Order</option>
            <option value="menu_view">Menu View</option>
            <option value="reservation">Reservation</option>
        </select>
        <select name="table_id" class="border rounded px-3 py-2 text-sm">
            <option value="">No Table</option>
            @foreach($tables as $t)
                <option value="{{ $t->id }}">{{ $t->name }}</option>
            @endforeach
        </select>
        <button class="bg-fulala-red text-white px-4 py-2 rounded text-sm">Generate</button>
    </form>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
    @foreach($qrCodes as $qr)
    <div class="bg-white rounded-lg p-4 shadow-sm text-center">
        <p class="font-mono text-xs mb-2">{{ $qr->code }}</p>
        <p class="text-xs text-gray-500 mb-1">{{ $qr->type }}</p>
        <p class="text-xs text-gray-400 truncate">{{ $qr->url }}</p>
        <p class="text-xs text-gray-400 mt-2">Scans: {{ $qr->scans_count }}</p>
    </div>
    @endforeach
</div>
@endsection
