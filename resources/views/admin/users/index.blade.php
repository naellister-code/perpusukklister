@extends('layouts.dashboard')

@section('title', 'Data Pengguna')

@section('content')

<div class="p-6 max-w-7xl mx-auto">

    {{-- Header --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">
            Data Pengguna
        </h1>
        <p class="text-gray-500 mt-1">
            Daftar semua akun pengguna yang terdaftar dalam sistem
        </p>
    </div>


    {{-- 🔍 Search --}}
    <div class="mb-6">
        <form method="GET" action="{{ route('users.index') }}">
            <div class="flex gap-3">
                
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari berdasarkan nama atau email..."
                       class="w-full border border-gray-300 focus:ring-2 focus:ring-emerald-500 focus:outline-none px-4 py-3 rounded-xl shadow-sm">

                <button type="submit"
                        class="flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl shadow-md font-semibold transition">

                    <!-- Icon Search -->
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="2">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z" />
                    </svg>

                    Cari
                </button>

                @if(request('search'))
                <a href="{{ route('users.index') }}"
                   class="bg-gray-400 hover:bg-gray-500 text-white px-6 py-3 rounded-xl shadow-md font-semibold transition">
                    Reset
                </a>
                @endif

            </div>
        </form>
    </div>


    {{-- Card Table --}}
    <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">

        <div class="overflow-x-auto">

            <table class="w-full">

                <thead class="bg-gradient-to-r from-emerald-500 to-cyan-500 text-white">
                    <tr>
                        <th class="p-4 text-left w-16">No</th>
                        <th class="p-4 text-left">Nama</th>
                        <th class="p-4 text-left">Email</th>
                        <th class="p-4 text-left">Role</th>
                        <th class="p-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="text-gray-700">

                    @forelse($users as $index => $user)

                    <tr class="border-b hover:bg-emerald-50 transition duration-200">

                        <td class="p-4 font-semibold">
                            {{ $index + 1 }}
                        </td>

                        <td class="p-4">
                            <div class="flex items-center gap-3">

                                <div class="w-10 h-10 bg-emerald-500 text-white flex items-center justify-center rounded-full font-bold">
                                    {{ strtoupper(substr($user->name,0,1)) }}
                                </div>

                                <span class="font-medium">
                                    {{ $user->name }}
                                </span>

                            </div>
                        </td>

                        <td class="p-4">
                            {{ $user->email }}
                        </td>

                        <td class="p-4">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>

                        <td class="p-4 text-center">
                            <form method="POST" action="{{ route('users.destroy', $user->id) }}" 
                                  onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-400">
                            Tidak ada data pengguna
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection