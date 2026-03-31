<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.index');
    }

    public function cetak()
    {
        $type = request('type');

        if ($type == 'buku') {

            $books = Book::with('kategoris')->get();
            $totalBuku = $books->count();
            $totalKategori = Kategori::count();
            $totalStok = $books->sum('stok');

            $pdf = Pdf::loadView('laporan.buku_pdf', compact(
                'books',
                'totalBuku',
                'totalKategori',
                'totalStok'
            ));

            return $pdf->stream('laporan-data-buku.pdf');
        }

        if ($type == 'peminjaman') {

            $peminjaman = Peminjaman::with(['user','book'])->get();
            $totalPinjam = $peminjaman->count();
            $sedangDipinjam = $peminjaman->where('status_peminjaman', 'Dipinjam')->count();
            $pending = $peminjaman->where('status_peminjaman', 'Pending')->count();
            $ditolak = $peminjaman->where('status_peminjaman', 'Ditolak')->count();
            $dikembalikan = $peminjaman->where('status_peminjaman', 'Dikembalikan')->count();

            $pdf = Pdf::loadView('laporan.peminjaman_pdf', compact(
                'peminjaman',
                'totalPinjam',
                'sedangDipinjam',
                'pending',
                'ditolak',
                'dikembalikan'
            ));

            return $pdf->stream('laporan-peminjaman.pdf');
        }

        if ($type == 'user') {

            $users = User::all();
            $totalUser = $users->count();
            $totalAdmin = $users->where('role', 'admin')->count();
            $totalPetugas = $users->where('role', 'petugas')->count();
            $totalUserBiasa = $users->where('role', 'user')->count();

            $pdf = Pdf::loadView('laporan.user_pdf', compact(
                'users',
                'totalUser',
                'totalAdmin',
                'totalPetugas',
                'totalUserBiasa'
            ));

            return $pdf->stream('laporan-data-user.pdf');
        }

        abort(404);
    }
}
