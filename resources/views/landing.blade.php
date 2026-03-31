<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookVerse - Your Digital Reading Universe</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html { scroll-behavior: smooth; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfeff 100%);
            color: #1f2937;
        }

        /* Navbar Styles */
        .navbar {
            background: linear-gradient(180deg, rgba(255,255,255,0.95) 0%, rgba(255,255,255,0.8) 100%);
            transition: background 0.3s ease;
            border-bottom: 1px solid rgba(5, 150, 105, 0.1);
        }
        .navbar.scrolled {
            background: rgba(255,255,255,0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        .navbar a {
            color: #1f2937;
        }
        .navbar a:hover {
            color: #059669;
        }

        /* Button Styles */
        .btn-primary {
            background: linear-gradient(135deg, #059669, #0891b2);
            transition: all .25s ease;
        }
        .btn-primary:hover { 
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
        }

        /* Search Bar Styles */
        .search-container {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }
        .search-input {
            width: 100%;
            padding: 16px 20px 16px 50px;
            border: 2px solid rgba(5, 150, 105, 0.2);
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            font-size: 16px;
            transition: all 0.3s ease;
        }
        .search-input:focus {
            outline: none;
            border-color: #059669;
            box-shadow: 0 0 0 4px rgba(5, 150, 105, 0.1);
        }
        .search-icon {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        /* Book Card Netflix Style */
        .book-card-netflix {
            position: relative;
            overflow: hidden;
            border-radius: 12px;
            transition: all 0.3s ease;
            flex-shrink: 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            background: white;
            aspect-ratio: 2/3;
        }
        .book-card-netflix:hover {
            transform: scale(1.05);
            z-index: 10;
            box-shadow: 0 20px 40px rgba(5, 150, 105, 0.3);
        }
        .book-card-netflix img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .book-card-netflix .overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: transparent;
            padding: 12px 10px;
            opacity: 1;
            transition: all 0.3s ease;
        }
        .book-card-netflix:hover .overlay {
            background: linear-gradient(0deg, rgba(5, 150, 105, 0.98) 0%, rgba(5, 150, 105, 0.85) 60%, transparent 100%);
            padding: 16px 10px;
        }
        .book-card-netflix .overlay h3 {
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 4px;
            line-height: 1.3;
            color: white;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.8);
        }
        .book-card-netflix .overlay p {
            font-size: 13px;
            opacity: 0.95;
            color: white;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.8);
        }
        .book-card-netflix .add-koleksi-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: rgba(255, 255, 255, 0.95);
            border: none;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            opacity: 0;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .book-card-netflix:hover .add-koleksi-btn {
            opacity: 1;
        }
        .book-card-netflix .add-koleksi-btn:hover {
            background: #059669;
            transform: scale(1.1);
        }
        .book-card-netflix .add-koleksi-btn:hover i {
            color: white;
        }
        .book-card-netflix .add-koleksi-btn.in-collection {
            opacity: 1;
            background: #059669;
        }
        .book-card-netflix .add-koleksi-btn.in-collection i {
            color: white;
        }
        .book-card-netflix .rating-badge {
            position: absolute;
            top: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: blur(10px);
            padding: 4px 10px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            gap: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #fbbf24;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .book-card-netflix .rating-badge i {
            width: 14px;
            height: 14px;
        }

        /* Book Grid Container */
        .book-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 24px;
            max-width: 100%;
        }
        
        @media (min-width: 640px) {
            .book-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }
        
        @media (min-width: 768px) {
            .book-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        @media (min-width: 1024px) {
            .book-grid {
                grid-template-columns: repeat(4, 1fr);
            }
        }

        /* Scrollbar Styles */
        .scroll-container {
            display: flex;
            gap: 24px;
            overflow-x: auto;
            overflow-y: hidden;
            scrollbar-width: thin;
            scrollbar-color: #059669 #e5e7eb;
            padding: 24px 4px;
        }
        .scroll-container::-webkit-scrollbar {
            height: 8px;
        }
        .scroll-container::-webkit-scrollbar-track {
            background: #e5e7eb;
            border-radius: 10px;
        }
        .scroll-container::-webkit-scrollbar-thumb {
            background: #059669;
            border-radius: 10px;
        }

        /* Dropdown Genre Styles */
        .dropdown {
            position: relative;
        }
        
        .dropdown-menu {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%) translateY(-10px);
            background: rgba(255, 255, 255, 0.98);
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 1px solid rgba(5, 150, 105, 0.2);
            backdrop-filter: blur(20px);
            min-width: 320px;
            max-width: 400px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            padding: 16px;
        }
        
        .dropdown:hover .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }
        
        .dropdown-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        
        .dropdown-item {
            display: block;
            padding: 10px 14px;
            color: #4b5563;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #059669, #0891b2);
            color: white;
            transform: translateY(-2px);
        }
        
        .dropdown-item:hover {
            background: rgba(5, 150, 105, 0.2);
            color: #10b981;
        }
        
        .dropdown-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 12px 0;
        }
        
        .dropdown-footer .dropdown-item {
            background: linear-gradient(135deg, #059669, #0891b2);
            color: white;
            font-weight: 600;
            grid-column: span 2;
        }
        
        .dropdown-footer .dropdown-item:hover {
            background: linear-gradient(135deg, #047857, #0e7490);
        }
        
        /* Notification Dropdown Styles */
        .notification-dropdown {
            position: relative;
        }
        .notification-dropdown:hover .notification-menu {
            display: block;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar fixed top-0 w-full z-50">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 md:h-20 flex items-center justify-between">

        <!-- LOGO -->
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 md:w-10 md:h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-cyan-500">
                <i data-lucide="book-open" class="w-4 h-4 md:w-5 md:h-5 text-white"></i>
            </div>
            <span class="text-lg md:text-xl font-extrabold text-gray-800">
                Book<span class="text-emerald-600">Verse</span>
            </span>
        </div>

        <!-- MENU -->
        <ul class="hidden md:flex gap-8 font-medium text-sm">
            <li><a href="{{ route('landing') }}" class="text-gray-700 hover:text-emerald-600 transition">Home</a></li>
            
            <!-- Genre Dropdown -->
            <li class="dropdown">
                <a href="#" class="text-gray-700 hover:text-emerald-600 flex items-center gap-1 transition">
                    Genre
                    <i data-lucide="chevron-down" class="w-4 h-4"></i>
                </a>
                <div class="dropdown-menu">
                    <div class="dropdown-grid">
                        @if(isset($kategoris) && $kategoris->count() > 0)
                            @foreach($kategoris as $kategori)
                                <a href="{{ route('books.index', ['kategori' => $kategori->id]) }}" class="dropdown-item">
                                    {{ $kategori->nama }}
                                </a>
                            @endforeach
                        @endif
                    </div>
                    <div class="dropdown-divider"></div>
                    <div class="dropdown-footer">
                        <a href="{{ route('books.index') }}" class="dropdown-item">
                            Lihat Semua Genre
                        </a>
                    </div>
                </div>
            </li>
            
            <li><a href="{{ route('about') }}" class="text-gray-700 hover:text-emerald-600 transition">About</a></li>
            <li><a href="{{ route('contact') }}" class="text-gray-700 hover:text-emerald-600 transition">Contact</a></li>
        </ul>

        <!-- ACTION -->
        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="hidden md:block text-gray-700 hover:text-emerald-600 transition text-sm font-semibold">
                    Masuk
                </a>
                <a href="{{ route('login') }}?redirect=dashboard" class="btn-primary text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg text-sm font-semibold">
                    Dashboard
                </a>
            @endguest

            @auth
                <!-- Notification Bell -->
                @if(auth()->user()->role === 'user' && isset($notifications) && $notifications->count() > 0)
                <div class="relative notification-dropdown">
                    <button type="button" class="relative p-2 text-gray-700 hover:text-emerald-600 transition">
                        <i data-lucide="bell" class="w-5 h-5"></i>
                        <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                    </button>
                    
                    <!-- Notification Dropdown -->
                    <div class="notification-menu hidden absolute right-0 mt-2 w-80 bg-white rounded-lg shadow-xl border border-gray-200 z-50">
                        <div class="p-4 border-b border-gray-200">
                            <h3 class="font-bold text-gray-800 text-sm">Notifikasi Peminjaman</h3>
                        </div>
                        <div class="max-h-96 overflow-y-auto">
                            @foreach($notifications as $notif)
                                <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition">
                                    <div class="flex items-start gap-3">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0
                                            {{ $notif->status_peminjaman === 'Dipinjam' ? 'bg-green-100' : 'bg-red-100' }}">
                                            <i data-lucide="{{ $notif->status_peminjaman === 'Dipinjam' ? 'check-circle' : 'x-circle' }}" 
                                               class="w-5 h-5 {{ $notif->status_peminjaman === 'Dipinjam' ? 'text-green-600' : 'text-red-600' }}"></i>
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-sm font-semibold text-gray-800 mb-1">
                                                @if($notif->status_peminjaman === 'Dipinjam')
                                                    Peminjaman Disetujui
                                                @else
                                                    Peminjaman Ditolak
                                                @endif
                                            </p>
                                            <p class="text-xs text-gray-600 mb-2">
                                                <span class="font-medium">{{ $notif->book->judul }}</span>
                                            </p>
                                            @if($notif->status_peminjaman === 'Ditolak' && $notif->alasan_penolakan)
                                                <p class="text-xs text-red-600 bg-red-50 p-2 rounded">
                                                    {{ $notif->alasan_penolakan }}
                                                </p>
                                            @endif
                                            <p class="text-xs text-gray-400 mt-2">
                                                {{ $notif->updated_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="p-3 text-center border-t border-gray-200">
                            <a href="{{ route('peminjaman.index') }}" class="text-xs text-emerald-600 hover:text-emerald-700 font-semibold">
                                Lihat Semua Peminjaman →
                            </a>
                        </div>
                    </div>
                </div>
                @endif
                
                <span class="hidden md:block text-gray-700 text-sm font-medium">
                    Halo, {{ auth()->user()->name }}
                </span>
                
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('dashboard.admin') }}" class="btn-primary text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg text-sm font-semibold">
                        Dashboard
                    </a>
                @elseif(auth()->user()->role === 'petugas')
                    <a href="{{ route('dashboard.petugas') }}" class="btn-primary text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg text-sm font-semibold">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('dashboard.user') }}" class="btn-primary text-white px-4 md:px-6 py-2 md:py-2.5 rounded-lg text-sm font-semibold">
                        Dashboard
                    </a>
                @endif
                
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-gray-700 hover:text-red-600 transition text-sm font-semibold px-4 py-2 rounded-lg hover:bg-red-50">
                        Logout
                    </button>
                </form>
            @endauth
        </div>

    </div>
</nav>

<!-- SEARCH SECTION -->
<section class="pt-24 pb-8 px-6 md:px-10">
    <div class="max-w-7xl mx-auto">
        @if(session('success'))
            <div class="mb-6 px-6 py-4 rounded-xl bg-green-100 border border-green-300 text-green-800 text-center">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- HERO SECTION -->
        <div class="text-center mb-12">
            <h1 class="text-5xl md:text-6xl font-extrabold text-gray-900 mb-4">
                Selamat Datang di <span class="bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">BookVerse</span>
            </h1>
            <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                Jelajahi ribuan buku, pinjam favorit Anda, dan bagikan ulasan dengan komunitas pembaca
            </p>
        </div>
        
        <div class="search-container mb-8">
            <form action="{{ route('landing') }}" method="GET">
                <div class="relative">
                    <i data-lucide="search" class="search-icon w-5 h-5"></i>
                    <input type="text" 
                           name="search" 
                           value="{{ request('search') }}"
                           placeholder="Cari buku, penulis, atau kategori..." 
                           class="search-input">
                </div>
            </form>
        </div>
    </div>
</section>

<!-- KOLEKSI BUKU -->
<section id="koleksi" class="py-12 px-6 md:px-10">
    <div class="max-w-7xl mx-auto">

        <!-- Section Title -->
        <div class="mb-10">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">
                @if(request('search'))
                    Hasil Pencarian
                @else
                    Koleksi Buku Terbaru
                @endif
            </h2>
            <p class="text-gray-600">
                @if(request('search'))
                    Ditemukan {{ $books->count() }} buku untuk "{{ request('search') }}"
                @else
                    Jelajahi koleksi buku terbaru kami
                @endif
            </p>
        </div>

        <!-- Books Collection -->
        <div class="mb-12">
            @if(request('search'))
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Hasil pencarian untuk "{{ request('search') }}"
                    <span class="text-emerald-600">({{ $books->count() }} buku)</span>
                </h2>
            @endif
            
            <div class="book-grid">
                @forelse ($books as $book)
                    <div class="book-card-netflix">
                        <a href="{{ route('user.books.show', $book->id) }}" class="block w-full h-full">
                            <img src="{{ $book->cover ? asset('covers/' . $book->cover) : asset('images/buku1.jpeg') }}" 
                                 alt="{{ $book->judul }}"
                                 onerror="this.src='{{ asset('images/buku1.jpeg') }}'">
                            
                            <!-- Rating Badge -->
                            <div class="rating-badge">
                                <i data-lucide="star" class="fill-current"></i>
                                @if($book->reviews_avg_rating)
                                    {{ number_format($book->reviews_avg_rating, 1) }}
                                    <span class="text-xs opacity-75">({{ $book->reviews_count }})</span>
                                @else
                                    -
                                @endif
                            </div>
                            
                            <div class="overlay">
                                <h3 class="font-semibold text-sm text-white mb-1">{{ $book->judul }}</h3>
                                <p class="text-xs text-gray-300">{{ $book->penulis }}</p>
                                @if($book->kategoris && $book->kategoris->count() > 0)
                                    <p class="text-xs text-emerald-400 mt-1">
                                        {{ $book->kategoris->pluck('nama')->join(', ') }}
                                    </p>
                                @endif
                            </div>
                        </a>
                        
                        @auth
                            @if(auth()->user()->role === 'user')
                                <form action="{{ route('koleksi.store', $book->id) }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" 
                                            class="add-koleksi-btn {{ isset($userKoleksi) && in_array($book->id, $userKoleksi) ? 'in-collection' : '' }}"
                                            title="{{ isset($userKoleksi) && in_array($book->id, $userKoleksi) ? 'Sudah di koleksi' : 'Tambah ke koleksi' }}">
                                        <i data-lucide="{{ isset($userKoleksi) && in_array($book->id, $userKoleksi) ? 'check' : 'plus' }}" class="w-4 h-4 text-emerald-600"></i>
                                    </button>
                                </form>
                            @endif
                        @endauth
                    </div>
                @empty
                    <div class="text-center py-16">
                        <i data-lucide="book-x" class="w-16 h-16 text-gray-400 mx-auto mb-4"></i>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">
                            @if(request('search'))
                                Tidak ada buku yang ditemukan
                            @else
                                Belum ada buku tersedia
                            @endif
                        </h3>
                        @if(request('search'))
                            <p class="text-gray-500 mb-4">Coba kata kunci lain atau lihat semua koleksi</p>
                            <a href="{{ route('landing') }}" class="btn-primary text-white px-6 py-3 rounded-lg font-semibold">
                                Lihat Semua Buku
                            </a>
                        @endif
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</section>

<!-- KATEGORI POPULER -->
@if(!request('search') && isset($kategoris) && $kategoris->count() > 0)
<section class="py-16 px-6 md:px-10 bg-white/50">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-2">Jelajahi Berdasarkan Kategori</h2>
            <p class="text-gray-600">Temukan buku favorit Anda dari berbagai genre</p>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($kategoris->take(8) as $kategori)
                <a href="{{ route('books.index', ['kategori' => $kategori->id]) }}" 
                   class="group bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-lg hover:border-emerald-300 transition transform hover:scale-105">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-emerald-400 to-cyan-400 rounded-lg flex items-center justify-center text-white font-bold text-xl">
                            {{ strtoupper(substr($kategori->nama, 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="font-semibold text-gray-800 group-hover:text-emerald-600 transition">
                                {{ $kategori->nama }}
                            </h3>
                            <p class="text-xs text-gray-500">
                                {{ $kategori->books->count() }} buku
                            </p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
        
        @if($kategoris->count() > 8)
            <div class="text-center mt-8">
                <a href="{{ route('books.index') }}" 
                   class="inline-flex items-center gap-2 bg-emerald-600 text-white px-8 py-3 rounded-xl hover:bg-emerald-700 transition font-semibold shadow-lg">
                    Lihat Semua Kategori
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
        @endif
    </div>
</section>
@endif

<!-- CALL TO ACTION -->
@guest
<section class="py-16 px-6 md:px-10">
    <div class="max-w-4xl mx-auto">
        <div class="bg-gradient-to-r from-emerald-500 to-cyan-500 rounded-2xl shadow-2xl p-12 text-center text-white">
            <div class="mb-6">
                <i data-lucide="book-heart" class="w-16 h-16 mx-auto mb-4"></i>
            </div>
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Mulai Petualangan Membaca Anda</h2>
            <p class="text-lg mb-8 opacity-90">
                Bergabunglah dengan ribuan pembaca lainnya. Pinjam buku, tulis ulasan, dan bangun koleksi pribadi Anda.
            </p>
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="{{ route('register') }}" 
                   class="bg-white text-emerald-600 px-8 py-4 rounded-xl font-bold hover:bg-gray-100 transition shadow-lg">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" 
                   class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-xl font-bold hover:bg-white/10 transition">
                    Sudah Punya Akun
                </a>
            </div>
        </div>
    </div>
</section>
@endguest

<script>
    lucide.createIcons();
    
    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const navbar = document.querySelector('.navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
    
    // Notification dropdown toggle
    document.addEventListener('DOMContentLoaded', function() {
        const notifBtn = document.querySelector('.notification-dropdown button');
        const notifMenu = document.querySelector('.notification-menu');
        
        if (notifBtn && notifMenu) {
            notifBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                notifMenu.classList.toggle('hidden');
            });
            
            // Close when clicking outside
            document.addEventListener('click', function(e) {
                if (!notifBtn.contains(e.target) && !notifMenu.contains(e.target)) {
                    notifMenu.classList.add('hidden');
                }
            });
        }
    });
</script>

</body>
</html>
