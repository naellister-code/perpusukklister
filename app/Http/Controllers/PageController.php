<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kategori;

class PageController extends Controller
{
    public function landing(Request $request) {
        $kategoris = Kategori::withCount('books')->get();
        
        $query = \App\Models\Book::with('kategoris')
            ->withAvg('reviews', 'rating')
            ->withCount('reviews');
        
        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('judul', 'like', '%' . $searchTerm . '%')
                  ->orWhere('penulis', 'like', '%' . $searchTerm . '%')
                  ->orWhere('deskripsi', 'like', '%' . $searchTerm . '%')
                  ->orWhereHas('kategoris', function($q) use ($searchTerm) {
                      $q->where('nama', 'like', '%' . $searchTerm . '%');
                  });
            });
        }
        
        $books = $query->latest()->take(24)->get();
        
        // Get user's collection if authenticated
        $userKoleksi = [];
        if (auth()->check() && auth()->user()->role === 'user') {
            $userKoleksi = auth()->user()->koleksiBuku()->pluck('book_id')->toArray();
        }
        
        // Get notifications for authenticated users
        $notifications = [];
        if (auth()->check() && auth()->user()->role === 'user') {
            $notifications = \App\Models\Peminjaman::with('book')
                ->where('user_id', auth()->id())
                ->whereIn('status_peminjaman', ['Dipinjam', 'Ditolak'])
                ->where('updated_at', '>=', now()->subDays(7)) // Last 7 days
                ->latest('updated_at')
                ->take(5)
                ->get();
        }
        
        return view('landing', compact('kategoris', 'books', 'userKoleksi', 'notifications'));
    }

    public function about() {
        return view('about'); // untuk about.blade.php
    }

    public function contact() {
        return view('contact'); // untuk contact.blade.php
    }
}
