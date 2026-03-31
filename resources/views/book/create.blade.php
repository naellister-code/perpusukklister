@extends('layouts.dashboard')

@section('content')
<div class="p-8 max-w-2xl mx-auto">

    <h1 class="text-2xl font-bold mb-6">Tambah Buku</h1>

    {{-- ALERT ERROR VALIDASI --}}
    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="space-y-4 bg-white p-6 rounded-xl shadow">
        @csrf

        {{-- JUDUL --}}
        <div>
            <label class="block mb-1 font-medium">Judul Buku</label>
            <input type="text" name="judul"
                   value="{{ old('judul') }}"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
        </div>

        {{-- PENULIS --}}
        <div>
            <label class="block mb-1 font-medium">Penulis</label>
            <input type="text" name="penulis"
                   value="{{ old('penulis') }}"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
        </div>

        {{-- KATEGORI --}}
        <div>
            <label class="block mb-2 font-medium">Kategori (Pilih 1 atau lebih)</label>
            <div class="border rounded-lg p-4 bg-gray-50 max-h-64 overflow-y-auto">
                <div class="grid grid-cols-2 gap-3">
                    @foreach($kategoris as $k)
                        <label class="flex items-center gap-2 cursor-pointer hover:bg-white p-2 rounded transition">
                            <input type="checkbox" 
                                   name="kategori_ids[]" 
                                   value="{{ $k->id }}"
                                   {{ in_array($k->id, old('kategori_ids', [])) ? 'checked' : '' }}
                                   class="w-4 h-4 text-emerald-600 rounded focus:ring-emerald-500">
                            <span class="text-sm text-gray-700">{{ $k->nama }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">Centang satu atau lebih kategori untuk buku ini</p>
        </div>

        {{-- DESKRIPSI --}}
        <div>
            <label class="block mb-1 font-medium">Deskripsi/Synopsis</label>
            <textarea name="deskripsi" rows="4"
                      class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200"
                      placeholder="Ceritakan tentang buku ini...">{{ old('deskripsi') }}</textarea>
        </div>

        {{-- PENERBIT --}}
        <div>
            <label class="block mb-1 font-medium">Penerbit</label>
            <input type="text" name="penerbit"
                   value="{{ old('penerbit') }}"
                   placeholder="Contoh: Gramedia Pustaka Utama"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- TAHUN TERBIT --}}
            <div>
                <label class="block mb-1 font-medium">Tahun Terbit</label>
                <input type="number" name="tahun_terbit"
                       value="{{ old('tahun_terbit') }}"
                       placeholder="2024"
                       min="1900"
                       max="{{ date('Y') }}"
                       class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
            </div>

            {{-- JUMLAH HALAMAN --}}
            <div>
                <label class="block mb-1 font-medium">Jumlah Halaman</label>
                <input type="number" name="jumlah_halaman"
                       value="{{ old('jumlah_halaman') }}"
                       placeholder="350"
                       min="1"
                       class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
            </div>
        </div>

        {{-- STOK --}}
        <div>
            <label class="block mb-1 font-medium">Stok Buku</label>
            <input type="number" name="stok"
                   value="{{ old('stok', 1) }}"
                   min="0"
                   class="w-full border p-3 rounded-lg focus:ring focus:ring-emerald-200">
        </div>

        {{-- COVER --}}
        <div>
            <label class="block mb-1 font-medium">Cover Buku</label>
            <input type="file" name="cover"
                   class="w-full border p-3 rounded-lg">
        </div>

        {{-- BUTTON --}}
        <div class="flex justify-between mt-6">
            <a href="{{ route('books.index') }}"
               class="bg-gray-500 text-white px-5 py-3 rounded-lg hover:bg-gray-600">
               Kembali
            </a>

            <button type="submit"
                    class="bg-emerald-600 text-white px-6 py-3 rounded-lg hover:bg-emerald-700">
                Simpan Buku
            </button>
        </div>

    </form>
</div>
@endsection
