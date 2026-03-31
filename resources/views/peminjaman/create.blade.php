@extends('layouts.dashboard')

@section('content')
<div class="flex items-center justify-center py-10">
    <div class="w-full max-w-lg bg-white shadow-xl rounded-2xl p-8">

        {{-- HEADER --}}
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800">Pinjam Buku</h1>
            <p class="text-gray-500 text-sm mt-1">Isi data peminjaman buku dengan benar</p>
        </div>

        <form method="POST" action="{{ route('peminjaman.store') }}" class="space-y-6">
            @csrf

            {{-- PILIH BUKU --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Pilih Buku
                </label>
                <select name="book_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition"
                        required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $b)
                        <option value="{{ $b->id }}">{{ $b->judul }}</option>
                    @endforeach
                </select>
            </div>

            {{-- TANGGAL PINJAM --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Pinjam
                </label>
                <input type="date"
                       name="tanggal_peminjaman"
                       value="{{ date('Y-m-d') }}"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition"
                       required>
            </div>

            {{-- TANGGAL KEMBALI --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    Tanggal Pengembalian
                </label>
                <input type="date"
                       name="tanggal_pengembalian"
                       class="w-full border border-gray-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-400 focus:outline-none transition"
                       required>
            </div>

            {{-- BUTTON --}}
            <div class="flex gap-4 pt-4">
                <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-3 rounded-lg shadow-md transition">
                    Simpan
                </button>

                <a href="{{ route('peminjaman.index') }}"
                   class="w-full text-center bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold py-3 rounded-lg shadow-sm transition">
                    Batal
                </a>
            </div>

        </form>
    </div>
</div>
@endsection
