<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /*
    |-------------------------------------------------------
    | LIST PEMINJAMAN PENDING (ADMIN/PETUGAS)
    |-------------------------------------------------------
    */
    public function konfirmasiList(Request $request)
    {
        $query = Peminjaman::with(['user','book'])
                    ->where('status_peminjaman', 'Pending');

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->whereHas('user', function ($uq) use ($request) {
                    $uq->where('name', 'like', '%' . $request->search . '%');
                })
                ->orWhereHas('book', function ($bq) use ($request) {
                    $bq->where('judul', 'like', '%' . $request->search . '%');
                });
            });
        }

        $data = $query->latest()->paginate(10);

        return view('peminjaman.konfirmasi', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | LIST DATA PEMINJAMAN
    |-------------------------------------------------------
    */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->latest()->paginate(10);

        return view('peminjaman.index', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | RIWAYAT PEMINJAMAN
    |-------------------------------------------------------
    */
    public function riwayatPeminjaman(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->orderBy('tanggal_peminjaman','desc')
                      ->paginate(10);

        return view('riwayat.peminjaman', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | RIWAYAT PENGEMBALIAN
    |-------------------------------------------------------
    */
    public function riwayatPengembalian(Request $request)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book'])
                    ->where('status_peminjaman', 'Dikembalikan');

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        if ($request->filled('search')) {
            $query->whereHas('book', function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->orderBy('tanggal_pengembalian','desc')
                      ->paginate(10);

        return view('riwayat.pengembalian', compact('data'));
    }

    /*
    |-------------------------------------------------------
    | BUKTI PEMINJAMAN
    |-------------------------------------------------------
    */
    public function bukti($id)
    {
        $user = Auth::user();

        $query = Peminjaman::with(['user','book']);

        if ($user->role != 'admin' && $user->role != 'petugas') {
            $query->where('user_id', $user->id);
        }

        $peminjaman = $query->findOrFail($id);

        return view('user.bukti_peminjaman', compact('peminjaman'));
    }

    /*
    |-------------------------------------------------------
    | FORM CREATE
    |-------------------------------------------------------
    */
    public function create()
    {
        $books = Book::all();
        return view('peminjaman.create', compact('books'));
    }

    /*
    |-------------------------------------------------------
    | STORE PEMINJAMAN
    |-------------------------------------------------------
    */
    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'required|date|after_or_equal:tanggal_peminjaman'
        ]);

        // 🔴 CEK apakah buku sedang dipinjam siapa pun
        $sedangDipinjam = Peminjaman::where('book_id', $request->book_id)
            ->whereIn('status_peminjaman', ['Dipinjam', 'Pending'])
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku sedang dipinjam atau menunggu konfirmasi');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $request->book_id,
            'tanggal_peminjaman' => $request->tanggal_peminjaman,
            'tanggal_pengembalian' => $request->tanggal_pengembalian,
            'status_peminjaman' => 'Pending'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success','Permintaan peminjaman berhasil dikirim, menunggu konfirmasi admin');
    }

    /*
    |-------------------------------------------------------
    | QUICK PINJAM
    |-------------------------------------------------------
    */
    public function pinjam($id)
    {
        // 🔴 CEK apakah buku sedang dipinjam siapa pun
        $sedangDipinjam = Peminjaman::where('book_id', $id)
            ->whereIn('status_peminjaman', ['Dipinjam', 'Pending'])
            ->exists();

        if ($sedangDipinjam) {
            return back()->with('error', 'Buku sedang dipinjam atau menunggu konfirmasi');
        }

        Peminjaman::create([
            'user_id' => Auth::id(),
            'book_id' => $id,
            'tanggal_peminjaman' => now(),
            'tanggal_pengembalian' => now()->addDays(7),
            'status_peminjaman' => 'Pending'
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Permintaan peminjaman berhasil dikirim, menunggu konfirmasi admin');
    }

    /*
    |-------------------------------------------------------
    | KEMBALIKAN BUKU
    |-------------------------------------------------------
    */
    public function kembali($id)
    {
        $pinjam = Peminjaman::where('user_id', Auth::id())
                    ->findOrFail($id);
        
        $book = Book::findOrFail($pinjam->book_id);
        
        // Increase book stock
        $book->increment('stok');

        $pinjam->update([
            'tanggal_pengembalian' => now(),
            'status_peminjaman' => 'Dikembalikan'
        ]);

        return back()->with('success','Buku berhasil dikembalikan');
    }

    /*
    |-------------------------------------------------------
    | DELETE
    |-------------------------------------------------------
    */
    public function destroy($id)
    {
        $pinjam = Peminjaman::findOrFail($id);
        $pinjam->delete();

        return back()->with('success','Data peminjaman dihapus');
    }

    /*
    |-------------------------------------------------------
    | KONFIRMASI PEMINJAMAN (ADMIN/PETUGAS) - APPROVE
    |-------------------------------------------------------
    */
    public function konfirmasiPeminjaman($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $book = Book::findOrFail($peminjaman->book_id);
        
        // Check if stock is available
        if ($book->stok <= 0) {
            return back()->with('error', 'Stok buku tidak tersedia');
        }
        
        // Decrease book stock
        $book->decrement('stok');
        
        $peminjaman->update([
            'status_peminjaman' => 'Dipinjam'
        ]);

        return back()->with('success', 'Peminjaman berhasil disetujui');
    }

    /*
    |-------------------------------------------------------
    | TOLAK PEMINJAMAN (ADMIN/PETUGAS) - REJECT
    |-------------------------------------------------------
    */
    public function tolakPeminjaman(Request $request, $id)
    {
        $request->validate([
            'alasan_penolakan' => 'required|string|max:500'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        
        $peminjaman->update([
            'status_peminjaman' => 'Ditolak',
            'alasan_penolakan' => $request->alasan_penolakan
        ]);

        return back()->with('success', 'Peminjaman ditolak');
    }

    /*
    |-------------------------------------------------------
    | KONFIRMASI PENGEMBALIAN (ADMIN/PETUGAS)
    |-------------------------------------------------------
    */
    public function konfirmasiPengembalian($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);
        $book = Book::findOrFail($peminjaman->book_id);
        
        // Increase book stock
        $book->increment('stok');
        
        $peminjaman->update([
            'status_peminjaman' => 'Dikembalikan',
            'tanggal_pengembalian' => now()
        ]);

        return back()->with('success', 'Pengembalian berhasil dikonfirmasi');
    }
}
