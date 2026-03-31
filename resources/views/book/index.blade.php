@extends('layouts.dashboard')

@section('title', 'Koleksi Buku')

@section('content')

{{-- ALERT SUCCESS --}}
@if(session('success'))
    <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-xl shadow">
        {{ session('success') }}
    </div>
@endif

{{-- HEADER WITH ADD BUTTON --}}
<div class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Kelola Buku</h1>
    
    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
        <a href="{{ route('books.create') }}" 
           class="flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-xl hover:bg-emerald-700 transition font-semibold shadow-lg">
            <i data-lucide="plus" class="w-5 h-5"></i>
            Tambah Buku
        </a>
    @endif
</div>

{{-- SEARCH BAR --}}
<form method="GET" action="{{ route('books.index') }}"
      class="bg-white rounded-xl shadow p-4 mb-6 flex flex-wrap md:flex-nowrap gap-4 items-center">

    <div class="flex-1 relative">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5 absolute left-3 top-3.5 text-gray-400"
             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
        </svg>

        <input type="text" name="q" value="{{ request('q') }}"
               placeholder="Cari buku, penulis, kategori..."
               class="w-full pl-10 pr-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
    </div>

    <select name="filter" class="px-4 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:outline-none focus:ring-2 focus:ring-emerald-500">
        <option value="judul" {{ request('filter') === 'judul' ? 'selected' : '' }}>Judul</option>
        <option value="penulis" {{ request('filter') === 'penulis' ? 'selected' : '' }}>Penulis</option>
        <option value="kategori" {{ request('filter') === 'kategori' ? 'selected' : '' }}>Kategori</option>
    </select>

    <button type="submit"
            class="flex items-center gap-2 bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700 transition font-semibold shadow">
        Cari
    </button>

</form>

{{-- TITLE --}}
<h2 class="text-lg font-semibold mb-6 text-gray-800">
    {{ request('q') ? 'Hasil pencarian untuk' : 'Menampilkan' }}
    <span class="text-emerald-600">"{{ request('q') ?: 'Semua Buku' }}"</span>
</h2>

{{-- CONTENT --}}
@if(isset($books) && $books->count())
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">

        @foreach ($books as $book)

            @php
                $sedangDipinjam = \App\Models\Peminjaman::where('book_id', $book->id)
                    ->whereIn('status_peminjaman', ['Dipinjam', 'Pending'])
                    ->exists();

                $sudahAda = auth()->check() && auth()->user()->role === 'user'
                    ? auth()->user()->koleksiBuku->contains($book->id)
                    : false;
            @endphp

            <div class="bg-white rounded-xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">

                {{-- COVER --}}
                <img src="{{ $book->cover ? asset('covers/' . $book->cover) : asset('images/buku1.jpeg') }}"
                     alt="{{ $book->judul }}"
                     class="w-full h-60 object-cover"
                     onerror="this.src='{{ asset('images/buku1.jpeg') }}'">

                <div class="p-4 flex flex-col flex-1">

                    <h3 class="font-semibold text-sm line-clamp-2 mb-1 text-gray-800">
                        {{ $book->judul }}
                    </h3>

                    <p class="text-xs text-gray-500 mb-1">
                        {{ $book->penulis }}
                    </p>

                    @if($book->kategoris && $book->kategoris->count() > 0)
                        <div class="flex flex-wrap gap-1 mb-3">
                            @foreach($book->kategoris as $kat)
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full font-medium">
                                    {{ $kat->nama }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    {{-- USER BUTTONS --}}
                    @auth
                    @if(auth()->user()->role === 'user')

                        {{-- TAMBAH KE KOLEKSI --}}
                        @if(!$sudahAda)
                        <form action="{{ route('koleksi.store', $book->id) }}" method="POST" class="mb-2">
                            @csrf
                            <button class="w-full flex items-center justify-center gap-2 bg-indigo-600 text-white py-2 rounded-lg text-xs hover:bg-indigo-700 transition font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah ke Koleksi
                            </button>
                        </form>
                        @else
                            <p class="text-green-600 text-xs mb-2 text-center font-medium">✓ Sudah di Koleksi</p>
                        @endif

                        {{-- PINJAM BUKU --}}
                        @if(!$sedangDipinjam)
                        <form action="{{ route('peminjaman.pinjam', $book->id) }}" method="POST">
                            @csrf
                            <button class="w-full flex items-center justify-center gap-2 bg-emerald-600 text-white py-2 rounded-lg text-xs hover:bg-emerald-700 transition font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                                </svg>
                                Pinjam Buku
                            </button>
                        </form>
                        @else
                        <button disabled class="w-full bg-gray-300 text-gray-600 py-2 rounded-lg text-xs cursor-not-allowed">
                            Sedang Dipinjam
                        </button>
                        @endif

                    @endif
                    @endauth

                    {{-- ADMIN/PETUGAS BUTTONS --}}
                    @auth
                    @if(in_array(auth()->user()->role, ['admin', 'petugas']))
                    <div class="flex gap-2 mt-auto">
                        <a href="{{ route('books.edit', $book->id) }}"
                           class="flex-1 text-center border border-amber-400 text-amber-600 py-1.5 rounded-lg text-xs font-semibold hover:bg-amber-50 transition">
                            Edit
                        </a>

                        @if(auth()->user()->role === 'admin')
                        <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="w-full border border-red-400 text-red-600 py-1.5 rounded-lg text-xs font-semibold hover:bg-red-50 transition">
                                Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                    @endif
                    @endauth

                </div>
            </div>
        @endforeach

    </div>
@else
    <div class="bg-white rounded-xl shadow p-12 text-center">
        <div class="text-5xl mb-4">📚</div>
        <h3 class="text-lg font-semibold mb-2 text-gray-800">Buku tidak ditemukan</h3>
        <a href="{{ route('books.index') }}" class="text-emerald-600 hover:underline font-medium">
            Lihat semua buku
        </a>
    </div>
@endif

@endsection
