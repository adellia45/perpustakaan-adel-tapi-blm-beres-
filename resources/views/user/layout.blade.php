<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#effefa', 100:'#c8fff4', 200:'#91fee9', 300:'#53f5da', 400:'#20e0c6', 500:'#0bbfaa', 600:'#0d9689', 700:'#10766d', 800:'#125d58', 900:'#134d49' },
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen flex flex-col">

    <!-- Navbar -->
    <nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-primary-500 rounded-lg flex items-center justify-center">
                        <i class="fas fa-book-open text-white"></i>
                    </div>
                    <a href="{{ route('beranda') }}" class="text-xl font-bold text-gray-900">Perpustakaan</a>
                </div>

                <div class="hidden md:flex items-center gap-6">
                    <a href="{{ route('beranda') }}" class="text-sm font-medium {{ request()->routeIs('beranda') ? 'text-primary-600' : 'text-gray-600 hover:text-gray-900' }} transition">
                        <i class="fas fa-home mr-1.5"></i> Beranda
                    </a>
                    <a href="{{ route('user.riwayat') }}" class="text-sm font-medium {{ request()->routeIs('user.riwayat') ? 'text-primary-600' : 'text-gray-600 hover:text-gray-900' }} transition">
                        <i class="fas fa-history mr-1.5"></i> Riwayat
                    </a>
                    <a href="{{ route('profile.show') }}" class="text-sm font-medium {{ request()->routeIs('profile.*') ? 'text-primary-600' : 'text-gray-600 hover:text-gray-900' }} transition">
                        <i class="fas fa-user mr-1.5"></i> Profil
                    </a>
                </div>

                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-primary-100 text-primary-700 rounded-full flex items-center justify-center text-sm font-bold">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-sm text-gray-500 hover:text-red-500 transition" title="Keluar">
                            <i class="fas fa-sign-out-alt"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Mobile Nav -->
        <div class="md:hidden border-t border-gray-100 px-4 py-2 flex gap-4">
            <a href="{{ route('beranda') }}" class="text-xs font-medium {{ request()->routeIs('beranda') ? 'text-primary-600' : 'text-gray-500' }}">
                <i class="fas fa-home mr-1"></i> Beranda
            </a>
            <a href="{{ route('user.riwayat') }}" class="text-xs font-medium {{ request()->routeIs('user.riwayat') ? 'text-primary-600' : 'text-gray-500' }}">
                <i class="fas fa-history mr-1"></i> Riwayat
            </a>
            <a href="{{ route('profile.show') }}" class="text-xs font-medium {{ request()->routeIs('profile.*') ? 'text-primary-600' : 'text-gray-500' }}">
                <i class="fas fa-user mr-1"></i> Profil
            </a>
        </div>
    </nav>

    <!-- Content -->
    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-100 py-6 mt-auto">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} Perpustakaan. Semua hak dilindungi.
        </div>
    </footer>

</body>
</html>
