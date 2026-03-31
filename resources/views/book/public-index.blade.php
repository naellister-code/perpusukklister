<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Buku - BookVerse</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; }
        .glass { backdrop-filter: blur(14px); background: rgba(255,255,255,0.7); }

        .btn-primary {
            background: linear-gradient(135deg, #059669, #0891b2);
            transition: all .25s ease;
        }
        .btn-primary:hover { transform: translateY(-2px) scale(1.03); }
        .btn-primary:active { transform: scale(.95); }

        .book-card {
            transition: transform .25s ease, box-shadow .25s ease;
            cursor: pointer;
        }
        .book-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 40px rgba(0,0,0,.15);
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
            background: white;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
            border: 1px solid rgba(226, 232, 240, 0.8);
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
            color: #64748b;
            text-decoration: none;
            transition: all 0.2s ease;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            text-align: center;
            border: 1px solid transparent;
        }
        
        .dropdown-item:hover {
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            color: #059669;
            border-color: #d1fae5;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.15);
        }
        
        .dropdown-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 12px 0;
        }
        
        .dropdown-footer {
            text-align: center;
        }
        
        .dropdown-footer .dropdown-item {
            background: linear-gradient(135deg, #059669, #0891b2);
            color: white;
            font-weight: 600;
            grid-column: span 2;
        }
        
        .dropdown-footer .dropdown-item:hover {
            background: linear-gradient(135deg, #047857, #0e7490);
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .dropdown-menu {
                min-width: 280px;
                max-width: 320px;
            }
            
            .dropdown-grid {
                grid-template-columns: 1fr;
                gap: 6px;
            }
            
            .dropdown-item {
                padding: 12px 16px;
                text-align: left;
            }
            
            .dropdown-footer .dropdown-item {
                grid-column: span 1;
            }
        }
    </style>
</head>

<body class="bg-gradient-to-br from-slate-50 via-emerald-50 to-teal-50 min-h-screen overflow-x-hidden">

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50">
    <div class="glass border-b border-white/40">
        <div class="max-w-7xl mx-auto px-10 h-20 flex items-center justify-between">

            <!-- LOGO -->
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 flex items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-cyan-500">
                    <i data-lucide="book-open" class="w-5 h-5 text-white"></i>
                </div>
                <span class="text-xl font-extrabold text-emerald-700">
                    Book<span class="text-cyan-600">Verse</span>
                </span>
            </div>

            <!-- MENU -->
            <ul class="hidden md:flex gap-10 font-medium">
                <li><a href="{{ route('landing') }}" class="text-slate-600 hover:text-emerald-600">Home</a></li>
                
                <!-- Genre Dropdown -->
                <li class="dropdown">
                    <a href="#" class="text-emerald-700 flex items-center gap-1">
                        Genre
                        <i data-lucide="chevron-down" class="w-4 h-4"></i>
                    </a>
                    <div class="dropdown-menu">
                        <div class="dropdown-grid">
                            @if($kategoris->count() > 0)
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
                
                <li><a href="{{ route('about') }}" class="text-slate-600 hover:text-emerald-600">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-slate-600 hover:text-emerald-600">Contact</a></li>
            </ul>

            <!-- ACTION -->
            <div class="flex items-center gap-4">
                @guest
                    <a href="{{ route('login') }}"
                       class="px-6 py-2.5 rounded-2xl border border-emerald-600 text-emerald-600 font-semibold hover:bg-emerald-50 transition">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="btn-primary text-white px-6 py-2.5 rounded-2xl shadow-lg">
                        Register
                    </a>
                @endguest

                @auth
                    <a href="{{ optional(auth()->user())->role === 'admin'
                                ? route('dashboard.admin')
                                : route('dashboard.user') }}"
                       class="btn-primary text-white px-6 py-2.5 rounded-2xl shadow-lg">
                        Dashboard
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="pt-36 pb-32 relative max-w-7xl mx-auto px-6">

    <!-- HEADER -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-emerald-700 mb-4">
            @if($selectedKategori)
                Koleksi Buku {{ $selectedKategori->nama }}
            @else
                Koleksi Buku Digital
            @endif
        </h1>
        <p class="text-slate-600">
            @if($selectedKategori)
                Jelajahi koleksi buku kategori {{ $selectedKategori->nama }}
            @else
                Jelajahi berbagai koleksi buku digital kami
            @endif
        </p>
    </div>

    <!-- SEARCH BAR -->
    <form method="GET"
          action="{{ route('books.index') }}"
          class="bg-white rounded-2xl shadow p-4 mb-8 flex flex-wrap md:flex-nowrap gap-4 items-center">

        <div class="flex-1 relative">
            <i data-lucide="search" class="w-5 h-5 absolute left-3 top-3.5 text-gray-400"></i>
            <input type="text"
                   name="q"
                   value="{{ request('q') }}"
                   placeholder="Cari buku, penulis, kategori..."
                   class="w-full pl-10 pr-4 py-3 rounded-xl bg-gray-100
                          focus:outline-none focus:ring-2 focus:ring-indigo-500">
        </div>

        <select name="filter"
                class="px-4 py-3 rounded-xl bg-gray-100 focus:outline-none">
            <option value="judul" {{ request('filter') === 'judul' ? 'selected' : '' }}>Judul</option>
            <option value="penulis" {{ request('filter') === 'penulis' ? 'selected' : '' }}>Penulis</option>
            <option value="kategori" {{ request('filter') === 'kategori' ? 'selected' : '' }}>Kategori</option>
        </select>

        <!-- Hidden input to maintain category filter -->
        @if(request('kategori'))
            <input type="hidden" name="kategori" value="{{ request('kategori') }}">
        @endif

        <button type="submit"
                class="flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-xl
                       hover:bg-emerald-700 transition font-semibold shadow-md">
            <i data-lucide="search" class="w-4 h-4"></i>
            Cari
        </button>

    </form>

    <!-- CATEGORY FILTER -->
    <div class="mb-8">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('books.index') }}"
               class="px-4 py-2 rounded-full {{ !request('kategori') ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 hover:bg-emerald-50' }} transition">
                Semua
            </a>
            @foreach($kategoris as $kategori)
                <a href="{{ route('books.index', ['kategori' => $kategori->id]) }}"
                   class="px-4 py-2 rounded-full {{ request('kategori') == $kategori->id ? 'bg-emerald-600 text-white' : 'bg-white text-slate-600 hover:bg-emerald-50' }} transition">
                    {{ $kategori->nama }}
                </a>
            @endforeach
        </div>
    </div>

    <!-- RESULTS INFO -->
    <h2 class="text-lg font-semibold mb-6">
        {{ request('q') ? 'Hasil pencarian untuk' : 'Menampilkan' }}
        <span class="font-bold">
            "{{ request('q') ?: ($selectedKategori ? $selectedKategori->nama : 'Semua Buku') }}"
        </span>
        <span class="text-slate-500 font-normal">({{ $books->count() }} buku)</span>
    </h2>

    <!-- BOOKS GRID -->
    @if($books->count())
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
            @foreach ($books as $book)
                <div class="book-card bg-white rounded-2xl shadow hover:shadow-xl transition overflow-hidden flex flex-col">
                    <!-- COVER -->
                    <img
                        src="{{ $book->cover 
                            ? asset('covers/' . $book->cover) . '?v=' . time()
                            : asset('images/buku1.jpeg') }}"
                        alt="{{ $book->judul }}"
                        class="w-full h-60 object-cover"
                        onerror="this.src='{{ asset('images/buku1.jpeg') }}'">

                    <div class="p-4 flex flex-col flex-1">
                        <h3 class="font-semibold text-sm line-clamp-2 mb-1">
                            {{ $book->judul }}
                        </h3>

                        <p class="text-xs text-gray-500">
                            {{ $book->penulis }}
                        </p>

                        <p class="text-xs text-emerald-500 mb-3">
                            {{ $book->kategori->nama ?? '' }}
                        </p>

                        @if($book->reviews_avg_rating)
                            <div class="flex items-center gap-1 mb-3">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-3 h-3 {{ $i <= round($book->reviews_avg_rating) ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-xs text-gray-500">({{ number_format($book->reviews_avg_rating, 1) }})</span>
                            </div>
                        @endif

                        <!-- LOGIN PROMPT -->
                        @guest
                            <div class="mt-auto">
                                <a href="{{ route('login') }}"
                                   class="w-full flex items-center justify-center gap-2
                                          bg-emerald-600 text-white py-2 rounded-lg text-xs
                                          hover:bg-emerald-700 transition font-semibold
                                          shadow-md hover:shadow-lg">
                                    <i data-lucide="log-in" class="w-4 h-4"></i>
                                    Login untuk Pinjam
                                </a>
                            </div>
                        @endguest

                        @auth
                            <div class="mt-auto">
                                <a href="{{ route('user.books.show', $book->id) }}"
                                   class="w-full flex items-center justify-center gap-2
                                          bg-emerald-600 text-white py-2 rounded-lg text-xs
                                          hover:bg-emerald-700 transition font-semibold
                                          shadow-md hover:shadow-lg">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                    Lihat Detail
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <div class="text-5xl mb-4">📚</div>
            <h3 class="text-lg font-semibold mb-2">Buku tidak ditemukan</h3>
            <p class="text-slate-600 mb-4">
                @if($selectedKategori)
                    Tidak ada buku dalam kategori {{ $selectedKategori->nama }}
                @else
                    Coba ubah kata kunci pencarian Anda
                @endif
            </p>
            <a href="{{ route('books.index') }}"
               class="text-emerald-600 hover:underline">
                Lihat semua buku
            </a>
        </div>
    @endif

    <!-- BACK TO HOME -->
    <div class="mt-12 text-center">
        <a href="{{ route('landing') }}"
           class="inline-flex items-center gap-2 text-slate-600 hover:text-emerald-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Beranda
        </a>
    </div>

</div>

<footer class="bg-slate-900 text-slate-400 py-12">
    <div class="max-w-7xl mx-auto px-10 text-center">
        © 2026 BookVerse. Made with 💚 for book lovers.
    </div>
</footer>

<script>
    lucide.createIcons();
</script>

</body>
</html>