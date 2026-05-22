@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Reservations</h1>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3">Guest</th>
                <th class="text-left px-4 py-3">Phone</th>
                <th class="text-left px-4 py-3">Party</th>
                <th class="text-left px-4 py-3">Date</th>
                <th class="text-left px-4 py-3">Time</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Table</th>
                <th class="text-left px-4 py-3">Notes</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($reservations as $r)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">{{ $r->guest_name }}</td>
                <td class="px-4 py-3">{{ $r->phone }}</td>
                <td class="px-4 py-3">{{ $r->party_size }}</td>
                <td class="px-4 py-3">{{ $r->date->format('d.m.Y') }}</td>
                <td class="px-4 py-3">{{ $r->time_slot }}</td>
                <td class="px-4 py-3">
                    <span class="text-xs px-2 py-0.5 rounded
                        {{ match($r->status) {
                            'confirmed' => 'bg-green-100 text-green-700',
                            'cancelled' => 'bg-red-100 text-red-700',
                            'no_show' => 'bg-gray-200 text-gray-600',
                            'completed' => 'bg-blue-100 text-blue-700',
                            default => 'bg-yellow-100 text-yellow-700'
                        } }}">
                        {{ $r->status }}
                    </span>
                </td>
                <td class="px-4 py-3">{{ $r->table?->name ?? 'Unassigned' }}</td>
                <td class="px-4 py-3 text-gray-500 max-w-[200px] truncate">{{ $r->notes }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $reservations->links() }}
@endsection
