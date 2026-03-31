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
            background: #0a0a0a;
            color: #fff;
        }
        .hero-book {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(10,10,10,1)),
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
            background: rgba(20, 20, 20, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="fixed top-0 w-full z-50 bg-black/95 backdrop-blur-lg border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-6 md:px-10 h-16 md:h-20 flex ite
            <img src="{{ $book->cover ? asset('covers/' . $book->cover) : asset('images/buku1.jpeg') }}" 
                 alt="{{ $book->judul }}" 
                 class="w-full max-w-md mx-auto rounded-2xl shadow-xl">
        </div>
        
        <div>
            @if($book->kategoris && $book->kategoris->count() > 0)
                <div class="mb-4 flex flex-wrap gap-2">
                    @foreach($book->kategoris as $kat)
                        <span class="inline-block px-3 py-1 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                            {{ $kat->nama }}
                        </span>
                    @endforeach
                </div>
            @endif
            
            <h1 class="text-4xl font-bold text-slate-900 mb-4">{{ $book->judul }}</h1>
            <p class="text-xl text-slate-600 mb-6">oleh {{ $book->penulis }}</p>
            
            @if($book->reviews_avg_rating)
                <div class="flex items-center gap-2 mb-6">
                    <div class="flex">
                        @for($i = 1; $i <= 5; $i++)
                            <i data-lucide="star" class="w-5 h-5 {{ $i <= round($book->reviews_avg_rating) ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                        @endfor
                    </div>
                    <span class="text-slate-600">({{ number_format($book->reviews_avg_rating, 1) }} dari {{ $book->reviews->count() }} review)</span>
                </div>
            @endif
            
            @if($book->deskripsi)
                <div class="mb-8">
                    <h3 class="text-lg font-semibold mb-3">Deskripsi</h3>
                    <p class="text-slate-600 leading-relaxed">{{ $book->deskripsi }}</p>
                </div>
            @endif
            
            <!-- BOOK DETAILS -->
            <div class="mb-8 bg-slate-50 rounded-xl p-6">
                <h3 class="text-lg font-semibold mb-4">Detail Buku</h3>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    @if($book->penerbit)
                        <div>
                            <span class="text-slate-500">Penerbit:</span>
                            <p class="font-medium text-slate-900">{{ $book->penerbit }}</p>
                        </div>
                    @endif
                    
                    @if($book->tahun_terbit)
                        <div>
                            <span class="text-slate-500">Tahun Terbit:</span>
                            <p class="font-medium text-slate-900">{{ $book->tahun_terbit }}</p>
                        </div>
                    @endif
                    
                    @if($book->jumlah_halaman)
                        <div>
                            <span class="text-slate-500">Jumlah Halaman:</span>
                            <p class="font-medium text-slate-900">{{ $book->jumlah_halaman }} halaman</p>
                        </div>
                    @endif
                    
                    <div>
                        <span class="text-slate-500">Stok Tersedia:</span>
                        <p class="font-medium {{ $book->stok > 0 ? 'text-emerald-600' : 'text-red-600' }}">
                            {{ $book->stok ?? 0 }} buku
                        </p>
                    </div>
                </div>
            </div>
            
            @guest
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-6 mb-6">
                    <h3 class="font-semibold text-emerald-900 mb-2">Ingin meminjam buku ini?</h3>
                    <p class="text-emerald-700 mb-4">Silakan login terlebih dahulu untuk dapat meminjam buku.</p>
                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-xl font-semibold hover:bg-emerald-700 transition">
                        <i data-lucide="log-in" class="w-4 h-4"></i>
                        Login Sekarang
                    </a>
                </div>
            @endguest
        </div>
    </div>
    
    @if($book->reviews->count() > 0)
        <div class="mt-16">
            <h3 class="text-2xl font-bold mb-8">Review Pembaca</h3>
            <div class="space-y-6">
                @foreach($book->reviews as $review)
                    <div class="bg-white rounded-xl p-6 shadow">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h4 class="font-semibold">{{ $review->user->name }}</h4>
                                <div class="flex items-center gap-2 mt-1">
                                    <div class="flex">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i data-lucide="star" class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400 fill-current' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-sm text-slate-500">{{ $review->created_at->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>
                        <p class="text-slate-600">{{ $review->review }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
    
    <div class="mt-12 text-center">
        <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-slate-600 hover:text-emerald-600 transition">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            Kembali ke Koleksi
        </a>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>