@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">
            Riwayat Peminjaman
        </h1>
        <p class="text-slate-500 text-sm mt-1">
            Daftar seluruh aktivitas peminjaman buku
        </p>
        <div class="w-16 h-1 bg-indigo-600 rounded mt-3"></div>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <form method="GET" action="{{ route(Route::currentRouteName()) }}" class="flex gap-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari berdasarkan judul buku..."
                   class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Cari
            </button>

            @if(request()->filled('search'))
                <a href="{{ route(Route::currentRouteName()) }}"
                   class="bg-gray-400 text-white px-4 py-2 rounded-lg hover:bg-gray-500 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <!-- Card -->
    <div class="bg-white shadow-sm border rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-left text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-6 py-4">No</th>
                        <th class="px-6 py-4">Nama</th>
                        <th class="px-6 py-4">Buku</th>
                        <th class="px-6 py-4">Tanggal Pinjam</th>
                        <th class="px-6 py-4">Status</th>
                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas')
                        <th class="px-6 py-4">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $item->user->name }}
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $item->book->judul }}
                            </td>

                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                @if($item->status_peminjaman == 'Pending')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                        Pending
                                    </span>
                                @elseif($item->status_peminjaman == 'Dipinjam')
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-700">
                                        Dipinjam
                                    </span>
                                @elseif($item->status_peminjaman == 'Ditolak')
                                    <div class="flex flex-col items-start gap-1">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-700">
                                            Ditolak
                                        </span>
                                        @if($item->alasan_penolakan)
                                        <button type="button" 
                                                onclick="showRejectReason('{{ addslashes($item->alasan_penolakan) }}')"
                                                class="text-xs text-red-600 underline hover:text-red-800">
                                            Lihat Alasan
                                        </button>
                                        @endif
                                    </div>
                                @else
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-700">
                                        Dikembalikan
                                    </span>
                                @endif
                            </td>

                            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'petugas')
                            <td class="px-6 py-4">
                                @php
                                    $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'petugas';
                                @endphp
                                <div class="flex gap-2">
                                    @if($item->status_peminjaman == 'Pending')
                                        <!-- Approve -->
                                        <form action="{{ route($routePrefix . '.peminjaman.konfirmasi', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3 py-1 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700 transition"
                                                    onclick="return confirm('Setujui peminjaman ini?')">
                                                Approve
                                            </button>
                                        </form>
                                        
                                        <!-- Reject -->
                                        <button type="button" 
                                                class="px-3 py-1 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 transition"
                                                onclick="openRejectModal({{ $item->id }}, '{{ auth()->user()->role }}')">
                                            Tolak
                                        </button>
                                    @elseif($item->status_peminjaman == 'Dipinjam')
                                        <!-- Konfirmasi Pengembalian -->
                                        <form action="{{ route($routePrefix . '.peminjaman.konfirmasi-kembali', $item->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="px-3 py-1 text-xs bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 transition"
                                                    onclick="return confirm('Konfirmasi pengembalian buku ini?')">
                                                Konfirmasi Kembali
                                            </button>
                                        </form>
                                    @endif
                                    
                                    <!-- Hapus -->
                                    <form action="{{ route($routePrefix . '.peminjaman.destroy', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="px-3 py-1 text-xs bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition"
                                                onclick="return confirm('Yakin ingin menghapus data ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ (auth()->user()->role === 'admin' || auth()->user()->role === 'petugas') ? '6' : '5' }}" class="px-6 py-10 text-center text-slate-400">
                                Data tidak ditemukan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $data->withQueryString()->links() }}
    </div>

    <!-- Button Kembali -->
    <div class="mt-6">
        <a href="{{ route('dashboard') }}"
           class="inline-block text-white px-5 py-3 rounded-lg shadow-md transition font-semibold"
           style="background-color: #6c757d;"
           onmouseover="this.style.backgroundColor='#5a6268'"
           onmouseout="this.style.backgroundColor='#6c757d'">
            ← Kembali
        </a>
    </div>

</div>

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

<!-- Modal Tolak Peminjaman -->
<div id="rejectModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-xl max-w-md w-full mx-4">
        <div class="p-6">
            <h3 class="text-lg font-bold text-slate-800 mb-4">Alasan Penolakan</h3>
            
            <form id="rejectForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-slate-700 mb-2">
                        Masukkan alasan penolakan peminjaman:
                    </label>
                    <textarea name="alasan_penolakan" 
                              rows="4" 
                              required
                              maxlength="500"
                              class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 outline-none"
                              placeholder="Contoh: Buku sedang dalam perbaikan..."></textarea>
                    <p class="text-xs text-slate-500 mt-1">Maksimal 500 karakter</p>
                </div>

                <div class="flex gap-3 justify-end">
                    <button type="button" 
                            onclick="closeRejectModal()"
                            class="px-4 py-2 text-sm bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                        Batal
                    </button>
                    <button type="submit" 
                            class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold">
                        Tolak Peminjaman
                    </button>
                </div>
            </form>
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

function openRejectModal(peminjamanId, userRole) {
    const modal = document.getElementById('rejectModal');
    const form = document.getElementById('rejectForm');
    
    const route = userRole === 'admin' 
        ? `/admin/peminjaman/${peminjamanId}/tolak`
        : `/petugas/peminjaman/${peminjamanId}/tolak`;
    
    form.action = route;
    modal.classList.remove('hidden');
}

function closeRejectModal() {
    const modal = document.getElementById('rejectModal');
    modal.classList.add('hidden');
}

// Close modals when clicking outside
document.getElementById('reasonModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeReasonModal();
    }
});

document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>

@endsection
