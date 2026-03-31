<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | BookVerse</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen relative">

    <!-- SIDEBAR -->
    <aside id="sidebar"
        class="w-64 bg-white fixed inset-y-0 left-0 border-r z-40
               transition-all duration-300 flex flex-col">

        <div class="p-6 border-b">
            <div class="flex items-center gap-2 mb-1">
                <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h2 class="text-xl font-bold bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">
                    BookVerse
                </h2>
            </div>
            <p class="text-xs text-gray-500 ml-8">Your Reading Universe</p>
        </div>

        <nav class="mt-6 space-y-1 px-4 text-sm text-slate-600">

            <!-- Home -->
            <a href="{{ route('landing') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
                Home
            </a>

            <!-- Dashboard -->
            <a href="{{ route('dashboard.user') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl
                      bg-emerald-50 text-emerald-700 font-semibold hover:bg-emerald-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 3h7v7H3V3zm11 0h7v11h-7V3zM3 13h7v8H3v-8z"/>
                </svg>
                Dashboard
            </a>

            <!-- Koleksi Buku -->
            <a href="{{ route('user.books.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M4 6a2 2 0 012-2h12v16H6a2 2 0 01-2-2V6z"/>
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 4v16"/>
                </svg>
                Koleksi Buku
            </a>

            <!-- Koleksi Saya -->
            <a href="{{ route('koleksi.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M3 7a2 2 0 012-2h3l2 2h9a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
                Koleksi Saya
            </a>

            <!-- Ulasan -->
            <a href="{{ route('reviews.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 10h8m-8 4h5M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.8L3 20l1.2-3.6A7.63 7.63 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                </svg>
                Ulasan Saya
            </a>

            <!-- Peminjaman -->
            <a href="{{ route('peminjaman.index') }}"
               class="flex items-center gap-3 px-4 py-2 rounded-xl hover:bg-gray-100 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8 7V3m8 4V3m-9 8h10m-11 9h12a2 2 0 002-2V7a2 2 0 00-2-2H6a2 2 0 00-2 2v11a2 2 0 002 2z"/>
                </svg>
                Peminjaman
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-red-100 text-red-600 w-full text-left transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                         fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M17 16l4-4m0 0l-4-4m4 4H7M7 4v16"/>
                    </svg>
                    Logout
                </button>
            </form>

        </nav>

    </aside>

    <!-- TOGGLE BUTTON -->
    <button onclick="toggleSidebar()"
        id="toggleBtn"
        class="fixed top-1/2 left-64 -translate-y-1/2 z-50
               bg-white border shadow rounded-full p-2
               hover:bg-gray-100 transition">
        <svg id="arrowIcon" class="w-5 h-5 text-slate-700"
            fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round"
                  d="M15 19l-7-7 7-7"/>
        </svg>
    </button>

    <!-- MAIN CONTENT -->
    <main id="mainContent" class="flex-1 ml-64 transition-all duration-300">
        <div class="pt-20 pb-20">
            <div class="max-w-7xl mx-auto px-10">

                <h1 class="text-3xl font-extrabold text-slate-800 mb-2">
                    Halo, {{ auth()->user()->name }} 👋
                </h1>
                <p class="text-slate-500 mb-10">
                    Welcome back to your reading universe ✨
                </p>

                <div class="grid md:grid-cols-3 gap-6 mb-14">

                    <div class="bg-white border rounded-2xl shadow-sm p-6">
                        <p class="text-sm text-slate-500">Buku Tersedia</p>
                        <h3 class="text-3xl font-bold mt-2">{{ $totalBuku }}</h3>
                    </div>

                    <div class="bg-white border rounded-2xl shadow-sm p-6">
                        <p class="text-sm text-slate-500">Ulasan Saya</p>
                        <h3 class="text-3xl font-bold mt-2">{{ $totalUlasan }}</h3>
                    </div>

                    <div class="bg-white border rounded-2xl shadow-sm p-6">
                        <p class="text-sm text-slate-500">Buku Dipinjam</p>
                        <h3 class="text-3xl font-bold mt-2">{{ $totalDipinjam }}</h3>
                    </div>

                </div>

            </div>
        </div>
    </main>
</div>

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const btn = document.getElementById('toggleBtn');
    const arrow = document.getElementById('arrowIcon');

    if (sidebar.classList.contains('-ml-64')) {
        sidebar.classList.remove('-ml-64');
        main.classList.remove('ml-0');
        main.classList.add('ml-64');
        btn.classList.remove('left-4');
        btn.classList.add('left-64');
        arrow.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>';
    } else {
        sidebar.classList.add('-ml-64');
        main.classList.remove('ml-64');
        main.classList.add('ml-0');
        btn.classList.remove('left-64');
        btn.classList.add('left-4');
        arrow.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>';
    }
}
</script>

</body>
</html>
