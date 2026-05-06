<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Perpustakaan')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { 50:'#effefa', 100:'#c8fff4', 200:'#91fee9', 300:'#53f5da', 400:'#20e0c6', 500:'#0bbfaa', 600:'#0d9689', 700:'#10766d', 800:'#125d58', 900:'#134d49' },
                        sidebar: '#0f172a',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Segoe UI', system-ui, sans-serif; }
        .sidebar-link { transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active { background: rgba(255,255,255,0.1); border-left: 3px solid #20e0c6; }
        .stat-card { transition: transform 0.2s, box-shadow 0.2s; }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 24px rgba(0,0,0,0.1); }
        .table-row:hover { background-color: #f8fafc; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 min-h-screen">

    <!-- Sidebar -->
    <aside class="fixed left-0 top-0 bottom-0 w-64 bg-sidebar text-white z-50 flex flex-col">
        <div class="p-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary-500 rounded-lg flex items-center justify-center">
                    <i class="fas fa-book-open text-white text-lg"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold leading-tight">Perpustakaan</h1>
                    <p class="text-xs text-gray-400">Panel Admin</p>
                </div>
            </div>
        </div>

        <nav class="flex-1 py-4 overflow-y-auto">
            <div class="px-4 mb-2 text-xs text-gray-500 uppercase tracking-wider">Menu Utama</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-th-large w-5 text-center"></i> Dashboard
            </a>
            <a href="{{ route('admin.books.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.books.*') ? 'active' : '' }}">
                <i class="fas fa-book w-5 text-center"></i> Data Buku
            </a>
            <a href="{{ route('admin.peminjaman.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.peminjaman.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding w-5 text-center"></i> Peminjaman
            </a>

            <div class="px-4 mt-6 mb-2 text-xs text-gray-500 uppercase tracking-wider">Manajemen</div>
            <a href="{{ route('admin.users.index') }}" class="sidebar-link flex items-center gap-3 px-6 py-3 text-sm {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="fas fa-users w-5 text-center"></i> Data Anggota
            </a>
        </nav>

        <div class="p-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-2">
                <div class="w-9 h-9 bg-primary-600 rounded-full flex items-center justify-center text-sm font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">Administrator</p>
                </div>
                <a href="{{ route('profile.show') }}" class="text-gray-400 hover:text-white" title="Profil">
                    <i class="fas fa-cog text-sm"></i>
                </a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 rounded-lg transition">
                    <i class="fas fa-sign-out-alt"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 min-h-screen">
        <div class="p-8">
            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif
            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            @yield('content')
        </div>
    </main>

</body>
</html>
