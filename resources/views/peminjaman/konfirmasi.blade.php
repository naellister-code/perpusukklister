@extends('layouts.dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">
            Konfirmasi Peminjaman
        </h1>
        <p class="text-slate-500 text-sm mt-1">
            Kelola permintaan peminjaman buku dari pengguna
        </p>
        <div class="w-16 h-1 bg-indigo-600 rounded mt-3"></div>
    </div>

    <!-- Search -->
    <div class="mb-6">
        <form method="GET" action="{{ auth()->user()->role === 'admin' ? route('admin.peminjaman.konfirmasi-list') : route('petugas.peminjaman.konfirmasi-list') }}" class="flex gap-3">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari berdasarkan nama user atau judul buku..."
                   class="w-full md:w-1/3 px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-400 focus:outline-none">

            <button type="submit"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                Cari
            </button>

            @if(request()->filled('search'))
                <a href="{{ auth()->user()->role === 'admin' ? route('admin.peminjaman.konfirmasi-list') : route('petugas.peminjaman.konfirmasi-list') }}"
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
                        <th class="px-6 py-4">Nama User</th>
                        <th class="px-6 py-4">Buku</th>
                        <th class="px-6 py-4">Tanggal Pinjam</th>
                        <th class="px-6 py-4">Tanggal Kembali</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($data as $item)
                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-medium text-slate-700">
                                {{ ($data->currentPage() - 1) * $data->perPage() + $loop->iteration }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-8 h-8 bg-indigo-500 text-white flex items-center justify-center rounded-full text-xs font-bold">
                                        {{ strtoupper(substr($item->user->name, 0, 1)) }}
                                    </div>
                                    {{ $item->user->name }}
                                </div>
                            </td>

                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $item->book->judul }}
                            </td>

                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($item->tanggal_peminjaman)->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-700">
                                    Pending
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <!-- Approve -->
                                    <form action="{{ auth()->user()->role === 'admin' ? route('admin.peminjaman.konfirmasi', $item->id) : route('petugas.peminjaman.konfirmasi', $item->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="px-4 py-2 text-xs bg-green-600 text-white rounded-lg hover:bg-green-700 transition font-semibold"
                                                onclick="return confirm('Setujui peminjaman ini?')">
                                            ✓ Approve
                                        </button>
                                    </form>
                                    
                                    <!-- Reject -->
                                    <button type="button" 
                                            class="px-4 py-2 text-xs bg-red-600 text-white rounded-lg hover:bg-red-700 transition font-semibold"
                                            onclick="openRejectModal({{ $item->id }}, '{{ auth()->user()->role }}')">
                                        ✗ Tolak
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                Tidak ada permintaan peminjaman yang menunggu konfirmasi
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

// Close modal when clicking outside
document.getElementById('rejectModal')?.addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>

@endsection
