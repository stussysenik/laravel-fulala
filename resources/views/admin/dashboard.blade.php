@extends('layouts.admin')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Orders Today</p>
        <p class="text-3xl font-bold text-fulala-red">{{ $stats['orders_today'] }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Pending</p>
        <p class="text-3xl font-bold text-yellow-500">{{ $stats['pending_orders'] }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Reservations</p>
        <p class="text-3xl font-bold text-blue-500">{{ $stats['reservations_today'] }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Active Tables</p>
        <p class="text-3xl font-bold text-green-500">{{ $stats['active_tables'] }}</p>
    </div>
    <div class="bg-white rounded-lg p-4 shadow-sm">
        <p class="text-sm text-gray-500">Menu Items</p>
        <p class="text-3xl font-bold text-purple-500">{{ $stats['menu_items'] }}</p>
    </div>
</div>

<div class="grid grid-cols-2 gap-6">
    <a href="/admin/menu" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">Menu Management</h2>
        <p class="text-sm text-gray-500 mt-1">Add, edit, toggle items and categories</p>
    </a>
    <a href="/admin/orders" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">Order Tracking</h2>
        <p class="text-sm text-gray-500 mt-1">View and update order statuses</p>
    </a>
    <a href="/admin/reservations" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">Reservations</h2>
        <p class="text-sm text-gray-500 mt-1">Manage bookings and table assignments</p>
    </a>
    <a href="/admin/floor-plans" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">Floor Plan Editor</h2>
        <p class="text-sm text-gray-500 mt-1">Arrange tables on the restaurant floor</p>
    </a>
    <a href="/admin/qr-codes" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">QR Codes</h2>
        <p class="text-sm text-gray-500 mt-1">Generate table QR codes for ordering</p>
    </a>
    <a href="/admin/settings" class="bg-white rounded-lg p-6 shadow-sm hover:shadow-md transition">
        <h2 class="font-semibold text-lg">Settings & Theme</h2>
        <p class="text-sm text-gray-500 mt-1">Colors, fonts, restaurant info</p>
    </a>
</div>
@endsection
