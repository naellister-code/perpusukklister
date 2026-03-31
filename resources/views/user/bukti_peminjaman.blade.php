@extends('layouts.dashboard')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-indigo-50 to-blue-100 py-12">
    <div class="max-w-3xl mx-auto px-4">

        <div class="bg-white shadow-2xl rounded-3xl p-10 border border-gray-100">

            <!-- Header -->
            <div class="text-center mb-8">
                <div class="flex items-center justify-center gap-3 mb-4">
                    <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-gradient-to-br from-emerald-500 to-cyan-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <h2 class="text-3xl font-bold text-emerald-700 tracking-wide">
                    Bukti Peminjaman Buku
                </h2>
                <p class="text-gray-500 mt-2">
                    BookVerse - Your Digital Reading Universe
                </p>
            </div>

            <!-- Nomor Transaksi -->
            <div class="bg-emerald-50 border border-emerald-100 rounded-xl p-4 mb-6 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Kode Transaksi</span>
                    <span class="font-semibold text-emerald-700">
                        BKV-{{ str_pad($peminjaman->id, 6, '0', STR_PAD_LEFT) }}
                    </span>
                </div>
                <div class="flex justify-between mt-2">
                    <span class="text-gray-500">Tanggal Cetak</span>
                    <span>{{ now()->format('d M Y, H:i') }}</span>
                </div>
            </div>

            <!-- Detail -->
            <div class="space-y-5 text-sm">

                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500">Nama Peminjam</span>
                    <span class="font-semibold">
                        {{ $peminjaman->user->name }}
                    </span>
                </div>

                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500">Judul Buku</span>
                    <span class="font-semibold">
                        {{ $peminjaman->book->judul }}
                    </span>
                </div>

                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500">Tanggal Pinjam</span>
                    <span>
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d-m-Y') }}
                    </span>
                </div>

                <div class="flex justify-between border-b pb-3">
                    <span class="text-gray-500">Tanggal Kembali</span>
                    <span>
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d-m-Y') }}
                    </span>
                </div>

                <div class="flex justify-between">
                    <span class="text-gray-500">Status</span>

                    @if($peminjaman->status_peminjaman == 'Dipinjam')
                        <span class="px-4 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                            Sedang Dipinjam
                        </span>
                    @else
                        <span class="px-4 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                            Sudah Dikembalikan
                        </span>
                    @endif
                </div>

            </div>

            <!-- Footer Buttons -->
            <div class="mt-10 flex justify-between">

                <!-- Tombol Kembali -->
                <a href="{{ route('peminjaman.index') }}"
                   class="inline-flex items-center gap-2 px-6 py-2 
                          bg-gray-500 hover:bg-gray-600 
                          text-white rounded-xl shadow 
                          transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M15 19l-7-7 7-7" />
                    </svg>

                    Kembali
                </a>

                <!-- Tombol Cetak -->
                <button onclick="window.print()"
                        class="inline-flex items-center gap-2 px-6 py-2 
                               bg-gradient-to-r from-emerald-600 to-cyan-600 hover:from-emerald-700 hover:to-cyan-700 
                               text-white rounded-xl shadow-md 
                               hover:scale-105 transform 
                               transition duration-300">

                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M6 9V4h12v5M6 18h12v-6H6v6zm-2-6h16a2 2 0 012 2v4H2v-4a2 2 0 012-2z"/>
                    </svg>

                    Cetak Bukti
                </button>

            </div>

        </div>
    </div>
</div>
@endsection