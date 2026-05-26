<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — FULALA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700" rel="stylesheet" />
</head>
<body class="bg-gray-50 text-gray-900 font-sans antialiased">
    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 h-14 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="/admin" class="font-bold text-fulala-red text-lg">FULALA Admin</a>
                <div class="flex gap-4 text-sm">
                    <a href="/admin/menu" class="hover:text-fulala-red">Menu</a>
                    <a href="/admin/orders" class="hover:text-fulala-red">Orders</a>
                    <a href="/admin/reservations" class="hover:text-fulala-red">Reservations</a>
                    <a href="/admin/tables" class="hover:text-fulala-red">Tables</a>
                    <a href="/admin/floor-plans" class="hover:text-fulala-red">Floor Plans</a>
                    <a href="/admin/qr-codes" class="hover:text-fulala-red">QR Codes</a>
                    <a href="/admin/gallery" class="hover:text-fulala-red">Gallery</a>
                    <a href="/admin/users" class="hover:text-fulala-red">Users</a>
                    <a href="/admin/settings" class="hover:text-fulala-red">Settings</a>
                </div>
            </div>
            <form method="POST" action="/admin/logout" class="m-0">
                @csrf
                <button class="text-sm text-gray-500 hover:text-red-500">Logout</button>
            </form>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto px-4 py-6">
        @if(session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded text-sm">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
