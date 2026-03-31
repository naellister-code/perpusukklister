@extends('layouts.dashboard')

@section('content')
<div class="p-10">

    <h1 class="text-3xl font-extrabold text-slate-800 mb-2">
        Halo, {{ auth()->user()->name }} 👋
    </h1>
    <p class="text-slate-500 mb-10">
        Welcome back to your reading universe ✨
    </p>

    @if(auth()->user()->role === 'admin')
    <div class="grid md:grid-cols-4 gap-6">

        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <p class="text-sm text-slate-500">Total Kategori</p>
            <h3 class="text-3xl font-bold">{{ $totalKategori }}</h3>
        </div>

        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <p class="text-sm text-slate-500">Total Buku</p>
            <h3 class="text-3xl font-bold">{{ $totalBuku }}</h3>
        </div>

        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <p class="text-sm text-slate-500">Total Ulasan</p>
            <h3 class="text-3xl font-bold">{{ $totalUlasan }}</h3>
        </div>

        <div class="bg-white border rounded-2xl shadow-sm p-6">
            <p class="text-sm text-slate-500">Total Pengguna</p>
            <h3 class="text-3xl font-bold">{{ $totalUser }}</h3>
        </div>

    </div>

    @if($totalPending > 0)
    <div class="mt-6">
        <a href="{{ route('admin.peminjaman.konfirmasi-list') }}" 
           class="block bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Peminjaman Menunggu Konfirmasi</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $totalPending }}</h3>
                    <p class="text-xs mt-2 opacity-80">Klik untuk melihat dan konfirmasi</p>
                </div>
                <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </a>
    </div>
    @endif

    @elseif(auth()->user()->role === 'petugas')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="bg-white border rounded-2xl p-6 shadow-sm">
            <p class="text-gray-500 text-sm">Total Buku</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalBuku }}</h3>
        </div>

        <div class="bg-white border rounded-2xl p-6 shadow-sm">
            <p class="text-gray-500 text-sm">Kategori</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalKategori }}</h3>
        </div>

        <div class="bg-white border rounded-2xl p-6 shadow-sm">
            <p class="text-gray-500 text-sm">Dipinjam Hari Ini</p>
            <h3 class="text-3xl font-bold mt-2">{{ $totalDipinjam }}</h3>
        </div>

    </div>

    @if($totalPending > 0)
    <div class="mt-6">
        <a href="{{ route('admin.peminjaman.konfirmasi-list') }}" 
           class="block bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-2xl shadow-lg p-6 hover:shadow-xl transition">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Peminjaman Menunggu Konfirmasi</p>
                    <h3 class="text-4xl font-bold mt-2">{{ $totalPending }}</h3>
                    <p class="text-xs mt-2 opacity-80">Klik untuk melihat dan konfirmasi</p>
                </div>
                <svg class="w-16 h-16 opacity-50" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </a>
    </div>
    @endif

    <div class="mt-10 bg-white p-6 rounded-2xl shadow-sm border">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terakhir</h2>

        <div class="space-y-3 text-sm text-gray-600">
            @forelse($activities as $act)
                <div class="flex justify-between border-b pb-2">
                    <span>
                        <strong>{{ $act->user_name }}</strong>
                        {{ $act->action }}
                    </span>
                    <span class="text-gray-400">
                        {{ $act->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <p class="text-gray-400">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>

    @else
    <div class="grid md:grid-cols-3 gap-6 mb-10">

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

    <!-- QUICK ACTIONS FOR USER -->
    <div class="grid md:grid-cols-2 gap-6 mb-10">
        <a href="{{ route('reviews.create') }}" 
           class="bg-gradient-to-r from-emerald-500 to-cyan-500 text-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition transform hover:scale-105">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-full p-4">
                    <i data-lucide="pen-line" class="w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold mb-1">Tulis Ulasan</h3>
                    <p class="text-sm opacity-90">Bagikan pendapat Anda tentang buku yang sudah dibaca</p>
                </div>
            </div>
        </a>

        <a href="{{ route('user.books.index') }}" 
           class="bg-gradient-to-r from-indigo-500 to-purple-500 text-white rounded-2xl shadow-lg p-8 hover:shadow-xl transition transform hover:scale-105">
            <div class="flex items-center gap-4">
                <div class="bg-white/20 rounded-full p-4">
                    <i data-lucide="book-open" class="w-8 h-8"></i>
                </div>
                <div>
                    <h3 class="text-2xl font-bold mb-1">Katalog Buku</h3>
                    <p class="text-sm opacity-90">Jelajahi koleksi buku dan pinjam sekarang</p>
                </div>
            </div>
        </a>
    </div>
    @endif

</div>

<script>
    lucide.createIcons();
</script>

@endsection
