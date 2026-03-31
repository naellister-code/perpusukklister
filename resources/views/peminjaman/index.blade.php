@extends('layouts.dashboard')

@section('title', 'Data Peminjaman')

@section('content')

{{-- HEADER --}}
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Peminjaman</h1>
        <p class="text-sm text-gray-500 mt-1">
            @if(auth()->user()->role == 'user')
                Daftar peminjaman buku Anda
            @else
                Daftar semua peminjaman buku
            @endif
        </p>
    </div>

    @if(auth()->user()->role == 'user')
    <a href="{{ route('peminjaman.create') }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2.5 rounded-lg shadow transition font-semibold text-sm">
        + Pinjam Buku
    </a>
    @endif
</div>

{{-- SEARCH BAR --}}
<div class="mb-6">
    <form method="GET" action="{{ route(Route::currentRouteName()) }}" class="flex gap-3">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari nama user atau judul buku..."
               class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

        <button type="submit"
                class="bg-emerald-600 text-white px-6 py-2.5 rounded-lg hover:bg-emerald-700 transition font-semibold">
            Cari
        </button>

        @if(request()->filled('search'))
            <a href="{{ route(Route::currentRouteName()) }}"
               class="bg-gray-400 text-white px-6 py-2.5 rounded-lg hover:bg-gray-500 transition font-semibold">
                Reset
            </a>
        @endif
    </form>
</div>

{{-- TABLE --}}
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">User</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Kembali</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">
            @forelse($data as $d)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $d->user->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ $d->book->judul }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">{{ \Carbon\Carbon::parse($d->tanggal_peminjaman)->format('d M Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700">
                        {{ $d->tanggal_pengembalian ? \Carbon\Carbon::parse($d->tanggal_pengembalian)->format('d M Y') : '-' }}
                    </td>

                    {{-- STATUS --}}
                    <td class="px-6 py-4 text-center">
                        @if($d->status_peminjaman == 'Pending')
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                Menunggu Konfirmasi
                            </span>
                        @elseif($d->status_peminjaman == 'Dipinjam')
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                Dipinjam
                            </span>
                        @elseif($d->status_peminjaman == 'Ditolak')
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                Ditolak
                            </span>
                        @else
                            <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                Dikembalikan
                            </span>
                        @endif
                    </td>

                    {{-- AKSI --}}
                    <td class="px-6 py-4">
                        <div class="flex justify-center items-center gap-2">

                            {{-- Tombol Bukti --}}
                            @if(in_array($d->status_peminjaman, ['Dipinjam', 'Dikembalikan']))
                            <a href="{{ route('user.bukti', $d->id) }}"
                               class="inline-flex items-center gap-1 px-3 py-1.5 text-xs
                                      bg-indigo-600 text-white rounded-lg
                                      hover:bg-indigo-700 transition font-semibold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                Bukti
                            </a>
                            @endif

                            {{-- Tombol Kembalikan --}}
                            @if($d->status_peminjaman == 'Dipinjam')
                                <form method="POST" action="{{ route('peminjaman.kembali', $d->id) }}">
                                    @csrf
                                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition">
                                        Kembalikan
                                    </button>
                                </form>
                            @elseif($d->status_peminjaman == 'Pending')
                                <span class="text-blue-600 text-xs font-medium">Menunggu...</span>
                            @elseif($d->status_peminjaman == 'Ditolak')
                                <button type="button" 
                                        onclick="showRejectReason('{{ addslashes($d->alasan_penolakan ?? 'Tidak ada alasan') }}')"
                                        class="text-red-600 text-xs font-medium underline hover:text-red-800">
                                    Lihat Alasan
                                </button>
                            @elseif($d->status_peminjaman == 'Dikembalikan')
                                <span class="text-green-600 text-xs font-medium">Selesai</span>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-6 py-10 text-center text-gray-400">
                        Tidak ada data peminjaman
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINATION --}}
@if($data->hasPages())
<div class="mt-6">
    {{ $data->withQueryString()->links() }}
</div>
@endif

@endsection

<!-- Modal Alasan Penolakan -->
<div id="reasonModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-slate-800">Alasan Penolakan</h3>
            </div>
            
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-4">
                <p id="reasonText" class="text-sm text-slate-700"></p>
            </div>

            <div class="flex justify-end">
                <button type="button" 
                        onclick="closeReasonModal()"
                        class="px-4 py-2 text-sm bg-slate-600 text-white rounded-lg hover:bg-slate-700 transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function showRejectReason(reason) {
    const modal = document.getElementById('reasonModal');
    const reasonText = document.getElementById('reasonText');
    reasonText.textContent = reason;
    modal.classList.remove('hidden');
}

function closeReasonModal() {
    const modal = document.getElementById('reasonModal');
    modal.classList.add('hidden');
}

// Close modal when clicking outside
document.getElementById('reasonModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeReasonModal();
    }
});
</script>
