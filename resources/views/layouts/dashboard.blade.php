<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | BookVerse</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-50">

<div class="flex min-h-screen">

<!-- SIDEBAR -->
<aside id="sidebar" class="w-64 bg-white fixed inset-y-0 left-0 border-r shadow-sm z-40 transition-all duration-300 flex flex-col">

    <!-- LOGO -->
    <div class="p-6 border-b">
        <div class="flex items-center gap-2">
            <svg class="w-7 h-7 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <div>
                <h2 class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">
                    BookVerse
                </h2>
                <p class="text-xs text-gray-500">
                    @if(auth()->user()->role === 'admin')
                        Admin Panel
                    @elseif(auth()->user()->role === 'petugas')
                        Petugas Panel
                    @else
                        User Panel
                    @endif
                </p>
            </div>
        </div>
    </div>

    <!-- NAVIGATION -->
    <nav class="flex-1 overflow-y-auto py-4 px-3">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-emerald-50 hover:text-emerald-700 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Dashboard
        </a>

        @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <!-- SECTION: MANAJEMEN BUKU -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen Buku</p>
        </div>

        <a href="{{ route('books.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Data Buku
        </a>

        <a href="{{ route('kategori.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
            </svg>
            Kategori
        </a>
        @endif

        @if(auth()->user()->role === 'admin')
        <!-- SECTION: MANAJEMEN USER -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Manajemen User</p>
        </div>

        <a href="{{ route('users.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            Data Pengguna
        </a>

        <a href="{{ route('petugas.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            Data Petugas
        </a>
        @endif

        @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <!-- SECTION: PEMINJAMAN -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Peminjaman</p>
        </div>

        <a href="{{ route('admin.peminjaman.konfirmasi-list') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Konfirmasi Peminjaman
        </a>

        <a href="{{ auth()->user()->role === 'admin' ? route('admin.riwayat.peminjaman') : route('petugas.riwayat.peminjaman') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            Riwayat Peminjaman
        </a>

        <a href="{{ auth()->user()->role === 'admin' ? route('admin.riwayat.pengembalian') : route('petugas.riwayat.pengembalian') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            Riwayat Pengembalian
        </a>
        @endif

        @if(auth()->user()->role === 'user')
        <!-- SECTION: KOLEKSI -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Koleksi</p>
        </div>

        <a href="{{ route('user.books.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            Katalog Buku
        </a>

        <a href="{{ route('koleksi.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
            </svg>
            Koleksi Saya
        </a>

        <!-- SECTION: PEMINJAMAN -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Peminjaman</p>
        </div>

        <a href="{{ route('peminjaman.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            Peminjaman Saya
        </a>
        @endif

        <!-- SECTION: LAINNYA -->
        <div class="mt-6 mb-2 px-4">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Lainnya</p>
        </div>

        <a href="{{ route('reviews.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            @if(auth()->user()->role === 'admin')
                Ulasan
            @else
                Ulasan Saya
            @endif
        </a>

        @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('laporan.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-700">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            Laporan
        </a>
        @endif

    </nav>

    <!-- FOOTER -->
    <div class="border-t p-3">
        <a href="{{ route('landing') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-gray-100 transition text-sm font-medium text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Beranda
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="flex items-center gap-3 px-4 py-2.5 rounded-lg hover:bg-red-50 text-red-600 w-full text-left transition text-sm font-medium">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                Logout
            </button>
        </form>
    </div>

</aside>

<!-- MAIN CONTENT -->
<main class="flex-1 ml-64">
    
    <!-- TOP BAR -->
    <div class="bg-white border-b px-6 py-4 sticky top-0 z-30 shadow-sm">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()" class="p-2 hover:bg-gray-100 rounded-lg transition">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h2 class="text-lg font-semibold text-gray-800">@yield('title', 'Dashboard')</h2>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="text-sm font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                </div>
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-500 text-white flex items-center justify-center rounded-full font-bold">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </div>
    </div>

    <!-- CONTENT -->
    <div class="p-6">
        @yield('content')
    </div>

</main>

</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('-ml-64');
}

// Initialize Lucide Icons
lucide.createIcons();
</script>

</body>
</html>
