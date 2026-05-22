@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Orders</h1>

<div class="bg-white rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="text-left px-4 py-3">#</th>
                <th class="text-left px-4 py-3">Customer</th>
                <th class="text-left px-4 py-3">Items</th>
                <th class="text-left px-4 py-3">Total</th>
                <th class="text-left px-4 py-3">Status</th>
                <th class="text-left px-4 py-3">Table</th>
                <th class="text-left px-4 py-3">Time</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @foreach($orders as $order)
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 font-mono text-xs">{{ $order->order_number }}</td>
                <td class="px-4 py-3">{{ $order->customer_name ?? '—' }}</td>
                <td class="px-4 py-3">{{ $order->items->count() }} items</td>
                <td class="px-4 py-3 font-medium">{{ $order->total }} Kč</td>
                <td class="px-4 py-3">
                    <form method="POST" action="/admin/orders/{{ $order->id }}/status" class="inline">
                        @csrf @method('PATCH')
                        <select name="status" onchange="this.form.submit()" class="text-xs border rounded px-1.5 py-0.5
                            {{ match($order->status) {
                                'completed' => 'bg-green-100 text-green-700',
                                'cancelled' => 'bg-red-100 text-red-700',
                                'preparing' => 'bg-yellow-100 text-yellow-700',
                                'ready' => 'bg-blue-100 text-blue-700',
                                default => 'bg-gray-100 text-gray-700'
                            } }}">
                            @foreach(['pending','confirmed','preparing','ready','served','completed','cancelled'] as $s)
                                <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                            @endforeach
                        </select>
                    </form>
                </td>
                <td class="px-4 py-3">{{ $order->table?->name ?? '—' }}</td>
                <td class="px-4 py-3 text-gray-500 text-xs">{{ $order->created_at->format('H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
{{ $orders->links() }}
@endsection
