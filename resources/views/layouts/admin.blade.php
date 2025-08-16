<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <title>@yield('title-page', 'Admin Futsal')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Bootstrap Icons + Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />

    <style>
        .bg-electric-blue { background-color: #0ea5e9; }
        .text-gold { color: #facc15; }
        .active-nav { background-color: #0284c7; }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="w-64 bg-electric-blue text-white flex-shrink-0 min-h-screen shadow-lg">
        <div class="p-5 text-center">
            <a href="{{ route('dashboard') }}" class="inline-flex items-center space-x-2">
                <img src="{{ asset('logo.png') }}" class="w-10 h-10" alt="Logo">
                <span class="text-lg font-bold">Futsal Admin</span>
            </a>
        </div>
        <nav class="mt-5 space-y-1 px-4">
            <a href="{{ route('lapangan.index') }}"
               class="flex items-center space-x-3 px-4 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('lapangan.*') ? 'active-nav' : '' }}">
                <i class="fas fa-futbol text-gold"></i>
                <span>Lapangan</span>
            </a>
            <a href="{{ route('booking.index') }}"
               class="flex items-center space-x-3 px-4 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('booking.*') ? 'active-nav' : '' }}">
                <i class="fas fa-calendar-check text-gold"></i>
                <span>Booking</span>
            </a>
            <a href="{{ route('pembayaran.index') }}"
               class="flex items-center space-x-3 px-4 py-2 rounded hover:bg-blue-700 {{ request()->routeIs('pembayaran.*') ? 'active-nav' : '' }}">
                <i class="fas fa-credit-card text-gold"></i>
                <span>Pembayaran</span>
            </a>
            <form method="POST" action="{{ route('logout') }}" class="mt-6 px-4">
                @csrf
                <button type="submit" class="w-full flex items-center space-x-3 text-left px-4 py-2 rounded hover:bg-red-600 bg-red-500">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Keluar</span>
                </button>
            </form>
        </nav>
    </aside>

    {{-- Main Content Area --}}
    <div class="flex-grow flex flex-col">
        {{-- Navbar --}}
        <header class="bg-white shadow px-6 py-4 flex items-center justify-between">
            <h1 class="text-xl font-semibold text-gray-700">@yield('title', 'Dashboard')</h1>
            <div class="relative group">
                <button class="flex items-center space-x-2 text-gray-700 focus:outline-none">
                    <i class="bi bi-person-fill"></i>
                    <span>{{ Auth::user()->name }}</span>
                    <i class="bi bi-caret-down-fill"></i>
                </button>
                <div class="absolute right-0 mt-2 w-40 bg-white rounded shadow hidden group-hover:block z-50">
                    <a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-gray-100">
                        <i class="bi bi-gear me-1"></i> Profil
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button onclick="event.preventDefault(); this.closest('form').submit();"
                                class="w-full text-left px-4 py-2 hover:bg-gray-100">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- Main Page Content --}}
        <main class="flex-grow bg-white p-6 overflow-y-auto">
            @yield('content')
        </main>
    </div>

</body>
</html>
