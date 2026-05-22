<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — FULALA</title>
    @vite(['resources/css/app.css'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600" rel="stylesheet" />
</head>
<body class="bg-fulala-cream font-sans antialiased min-h-screen flex items-center justify-center">
    <div class="w-full max-w-sm bg-white rounded-xl shadow-sm p-8">
        <h1 class="font-display text-3xl text-center text-fulala-red mb-6">FULALA</h1>
        @if($errors->any())
            <div class="mb-4 p-3 bg-red-100 text-red-700 text-sm rounded">{{ $errors->first() }}</div>
        @endif
        <form method="POST" action="/admin/login" class="space-y-4">
            @csrf
            <input type="email" name="email" placeholder="Email" required class="w-full border rounded-lg px-3 py-2">
            <input type="password" name="password" placeholder="Password" required class="w-full border rounded-lg px-3 py-2">
            <button class="w-full bg-fulala-red text-white py-3 rounded-lg font-medium hover:bg-fulala-red/90 transition">Sign In</button>
        </form>
    </div>
</body>
</html>
