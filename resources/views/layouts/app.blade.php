<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Booking Futsal' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal">

{{-- Navbar --}}
<nav class="bg-blue-600 p-4 shadow">
    <div class="container mx-auto flex justify-between items-center text-white">
        <div class="text-lg font-bold">BookingFutsal</div>
        <div class="flex items-center space-x-6">
            <a href="/" class="hover:text-yellow-300">Home</a>
            <a href="{{ route('lapangan.index') }}" class="hover:text-yellow-300">Lapangan</a>
            <a href="{{ route('booking.index') }}" class="hover:text-yellow-300">Booking</a>

            @guest   
                <a href="{{ route('login') }}" class="hover:text-yellow-300">Login</a>
                <a href="{{ route('register') }}" class="hover:text-yellow-300">Register</a>
            @endguest

            @auth
            <div class="relative group">
                <button class="flex items-center gap-2 hover:text-yellow-300 focus:outline-none">
                    <i class="bi bi-person-fill"></i>
                    {{ Auth::user()->name }}
                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                        <path d="M5.5 7l4.5 4.5L14.5 7z" />
                    </svg>
                </button>
                <div class="absolute right-0 mt-2 w-48 bg-white text-black rounded shadow-lg hidden group-hover:block z-50">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">
                        <i class="bi bi-gear-fill mr-2"></i> Profil
                    </a>
                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 hover:bg-gray-100">
                        <i class="bi bi-speedometer2 mr-2"></i> Admin Panel
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 hover:bg-gray-100">
                            <i class="bi bi-box-arrow-right mr-2"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
            @endauth
        </div>
    </div>
</nav>


    {{-- Main Content --}}
    <main>
        @yield('content')
    </main>

    {{-- Footer (Optional) --}}
    <footer class="text-center text-sm text-gray-500 py-4">
        &copy; {{ date('Y') }} BookingFutsal. All rights reserved.
    </footer>

</body>
</html>