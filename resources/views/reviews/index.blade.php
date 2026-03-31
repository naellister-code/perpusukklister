@extends('layouts.dashboard')

@section('content')
<div class="p-6 max-w-7xl mx-auto">

    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        Data Semua Ulasan
    </h1>

    <form method="GET" action="{{ route('reviews.index') }}" class="mb-6 flex gap-3">
        <input type="text" name="search" value="{{ request('search') }}" 
               placeholder="Cari buku, user, atau komentar..."
               class="w-full px-4 py-2 border rounded-xl focus:ring-2 focus:ring-indigo-500 outline-none">
        <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-xl hover:bg-indigo-700 transition">
            Cari
        </button>
        @if(request('search'))
            <a href="{{ route('reviews.index') }}" class="bg-gray-400 text-white px-6 py-2 rounded-xl hover:bg-gray-500 transition">
                Reset
            </a>
        @endif
    </form>

    @if(session('success'))
        <div class="mb-6 px-6 py-4 rounded-xl bg-green-100 border border-green-300 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-left">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Buku</th>
                    @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-4">User</th>
                    @endif
                    <th class="px-6 py-4">Rating</th>
                    <th class="px-6 py-4">Komentar</th>
                    @if(auth()->user()->role === 'admin')
                        <th class="px-6 py-4">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($reviews as $index => $review)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">{{ $reviews->firstItem() + $index }}</td>
                    <td class="px-6 py-4 font-medium">{{ $review->book->judul ?? '-' }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td class="px-6 py-4">{{ $review->user->name ?? '-' }}</td>
                    @endif
                    <td class="px-6 py-4 text-yellow-500">⭐ {{ $review->rating }}</td>
                    <td class="px-6 py-4 text-gray-600">{{ $review->comment }}</td>
                    @if(auth()->user()->role === 'admin')
                    <td class="px-6 py-4">
                        <form action="{{ route('reviews.destroy',$review->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ulasan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                                Hapus
                            </button>
                        </form>
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="p-8 text-center text-gray-500">
                        Belum ada ulasan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $reviews->links() }}
    </div>

    <div class="mt-8">
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-xl shadow transition duration-300">
            ← Kembali
        </a>
    </div>

</div>
@endsection
