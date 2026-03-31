<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $book->judul }} - BookVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #f0fdf4 0%, #ecfeff 100%);
            color: #1f2937;
        }
        .hero-book {
            background: linear-gradient(rgba(5, 150, 105, 0.1), rgba(8, 145, 178, 0.1)),
                        url('{{ $book->cover ? asset("covers/" . $book->cover) : asset("images/buku1.jpeg") }}') center/cover;
            min-height: 60vh;
        }
        .btn-primary {
            background: linear-gradient(135deg, #059669, #0891b2);
            transition: all .25s ease;
        }
        .btn-primary:hover { 
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(5, 150, 105, 0.4);
        }
        .glass {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(5, 150, 105, 0.1);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-white/95 backdrop-blur-lg border-b border-emerald-100">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 md:h-20 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span class="text-2xl font-bold bg-gradient-to-r from-emerald-600 to-cyan-600 bg-clip-text text-transparent">BookVerse</span>
        </a>
        <a href="/" class="text-gray-700 hover:text-emerald-600 transition">← Kembali</a>
    </div>
</nav>
<!-- Book Detail Section -->
<section class="py-20 px-6 md:px-10">
    <div class="max-w-7xl mx-auto">
        <div class="grid md:grid-cols-2 gap-12 items-start">
            
            <!-- Book Cover -->
            <div class="flex justify-center">
                <img src="{{ $book->cover ? asset('covers/' . $book->cover) : asset('images/buku1.jpeg') }}" 
                     alt="{{ $book->judul }}" 
                     class="w-full max-w-sm rounded-2xl shadow-2xl"
                     style="aspect-ratio: 2/3; object-fit: cover;">
            </div>
            
            <!-- Book Info -->
            <div>
                @if($book->kategoris && $book->kategoris->count() > 0)
                    <div class="mb-4 flex flex-wrap gap-2">
                        @foreach($book->kategoris as $kat)
                            <span class="inline-block px-4 py-2 bg-emerald-100 text-emerald-700 rounded-full text-sm font-semibold">
                                {{ $kat->nama }}
                            </span>
                        @endforeach
                    </div>
                @endif
                
                <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">{{ $book->judul }}</h1>
                <p class="text-xl text-gray-600 mb-6">oleh {{ $book->penulis }}</p>
                
                @if($book->reviews_avg_rating)
                    <div class="flex items-center gap-2 mb-8">
                        <div class="flex">
                            @for($i = 1; $i <= 5; $i++)
                                <i data-lucide="star" class="w-5 h-5 {{ $i <= round($book->reviews_avg_rating) ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                            @endfor
                        </div>
                        <span class="text-gray-600">({{ number_format($book->reviews_avg_rating, 1) }} dari {{ $book->reviews->count() }} review)</span>
                    </div>
                @endif
                
                @if($book->deskripsi)
                    <div class="mb-8">
                        <h3 class="text-lg font-semibold mb-3 text-gray-900">Deskripsi</h3>
                        <p class="text-gray-600 leading-relaxed">{{ $book->deskripsi }}</p>
                    </div>
                @endif
                
                <!-- BOOK DETAILS -->
                <div class="mb-8 bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <h3 class="text-lg font-semibold mb-4 text-gray-900">Detail Buku</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        @if($book->penerbit)
                            <div>
                                <span class="text-gray-500">Penerbit:</span>
                                <p class="font-medium text-gray-900">{{ $book->penerbit }}</p>
                            </div>
                        @endif
                        
                        @if($book->tahun_terbit)
                            <div>
                                <span class="text-gray-500">Tahun Terbit:</span>
                                <p class="font-medium text-gray-900">{{ $book->tahun_terbit }}</p>
                            </div>
                        @endif
                        
                        @if($book->jumlah_halaman)
                            <div>
                                <span class="text-gray-500">Jumlah Halaman:</span>
                                <p class="font-medium text-gray-900">{{ $book->jumlah_halaman }} halaman</p>
                            </div>
                        @endif
                        
                        <div>
                            <span class="text-gray-500">Stok Tersedia:</span>
                            <p class="font-medium {{ ($book->stok ?? 0) > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $book->stok ?? 0 }} buku
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- ACTION BUTTONS -->
                @auth
                    @php
                        $sedangDipinjam = \App\Models\Peminjaman::where('book_id', $book->id)
                            ->where('user_id', auth()->id())
                            ->where('status_peminjaman', 'Dipinjam')
                            ->exists();
                        
                        $stokTersedia = ($book->stok ?? 0) > 0;
                    @endphp
                    
                    @if(auth()->user()->role === 'user')
                        <div class="flex gap-4">
                            @if(!$sedangDipinjam && $stokTersedia)
                                <form action="{{ route('peminjaman.pinjam', $book->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    <button type="submit" class="w-full btn-primary text-white px-8 py-4 rounded-xl font-semibold text-lg inline-flex items-center justify-center gap-2 shadow-lg">
                                        <i data-lucide="book-open" class="w-5 h-5"></i>
                                        Pinjam Buku
                                    </button>
                                </form>
                            @elseif($sedangDipinjam)
                                <div class="flex-1 bg-gray-100 text-gray-500 px-8 py-4 rounded-xl font-semibold text-lg text-center">
                                    <i data-lucide="check-circle" class="w-5 h-5 inline mr-2"></i>
                                    Sudah Dipinjam
                                </div>
                            @else
                                <div class="flex-1 bg-red-50 text-red-600 px-8 py-4 rounded-xl font-semibold text-lg text-center">
                                    <i data-lucide="x-circle" class="w-5 h-5 inline mr-2"></i>
                                    Stok Habis
                                </div>
                            @endif
                        </div>
                        
                        <!-- TULIS ULASAN BUTTON -->
                        <div class="mt-4">
                            <a href="{{ route('reviews.create') }}?book_id={{ $book->id }}" 
                               class="w-full block text-center bg-gradient-to-r from-purple-500 to-pink-500 text-white px-8 py-4 rounded-xl font-semibold text-lg shadow-lg hover:shadow-xl transition transform hover:scale-105">
                                <i data-lucide="pen-line" class="w-5 h-5 inline mr-2"></i>
                                Tulis Ulasan untuk Buku Ini
                            </a>
                        </div>
                    @endif
                @else
                    <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6">
                        <h3 class="font-semibold text-emerald-900 mb-2">Ingin meminjam buku ini? 📚</h3>
                        <p class="text-emerald-700 mb-4">Login dulu yuk untuk bisa pinjam buku!</p>
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition shadow-lg">
                            <i data-lucide="log-in" class="w-4 h-4"></i>
                            Login Sekarang
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</section>
<!-- Reviews Section -->
@if($book->reviews->count() > 0)
<section class="py-16 px-6 md:px-10 bg-white/50">
    <div class="max-w-7xl mx-auto">
        <h3 class="text-3xl font-bold mb-8 text-gray-900">Review Pembaca 💬</h3>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach($book->reviews as $review)
                <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h4 class="font-semibold text-gray-900">{{ $review->user->name }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <div class="flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-500">{{ $review->created_at->format('d M Y') }}</span>
                            </div>
                        </div>
                    </div>
                    <p class="text-gray-600">{{ $review->review }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Back Button -->
<section class="py-12 px-6 md:px-10">
    <div class="max-w-7xl mx-auto text-center">
        <a href="/" class="inline-flex items-center gap-2 text-gray-600 hover:text-emerald-600 transition font-semibold">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Beranda
        </a>
    </div>
</section>

<script>lucide.createIcons();</script>
</body>
</html>