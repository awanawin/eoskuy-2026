<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EOSKUY - Event Organizer</title>
    
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen flex flex-col justify-between font-sans">

    <header class="bg-white shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-black text-blue-600 tracking-wider">EOSKUY</a>
            <nav class="flex items-center space-x-6 font-medium">
                <a href="/" class="text-sm text-gray-700 hover:text-blue-600">Buat Pesanan</a>
                @auth
                    <a href="/my-bookings" class="text-sm text-gray-700 hover:text-blue-600">Pesanan Saya</a>
                    <span class="text-sm text-gray-500 bg-gray-100 px-3 py-1 rounded-full border">👤 {{ auth()->user()->name }}</span>
                    @if(in_array(auth()->user()->role, ['admin', 'super_admin']))
                        <a href="/admin" class="text-sm bg-blue-600 text-white px-3 py-1.5 rounded-md hover:bg-blue-700 transition shadow-sm">Panel Admin</a>
                    @endif
                @else
                    <a href="/login" class="text-sm text-gray-700 hover:text-blue-600">Masuk</a>
                    <a href="/register" class="text-sm text-gray-700 hover:text-blue-600">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-grow py-10">
        {{ $slot }}
    </main>

    <footer class="bg-white border-t border-gray-200 py-6 text-center text-sm text-gray-500">
        &copy; {{ date('Y') }} <strong>EOSKUY</strong> - Event Organizer System. All Rights Reserved.
    </footer>

    @livewireScripts
</body>
</html>