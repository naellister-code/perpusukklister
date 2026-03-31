<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Kategori;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('kategoris')
                     ->withAvg('reviews', 'rating')
                     ->withCount('reviews');

        $search = $request->q;
        $filter = $request->filter;

        if ($search) {

            if ($filter == 'penulis') {
                $query->where('penulis', 'like', '%' . $search . '%');
            }
            elseif ($filter == 'kategori') {
                $query->whereHas('kategoris', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            }
            else {
                // default = judul
                $query->where('judul', 'like', '%' . $search . '%');
            }
        }

        $books = $query->latest()->get();

        return view('book.index', compact('books'));
    }

    public function show($id)
    {
        $book = Book::with('kategoris', 'reviews.user')->findOrFail($id);
        return view('book.show', compact('book'));
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('book.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'kategori_ids' => 'required|array|min:1',
            'kategori_ids.*' => 'exists:kategori,id',
            'cover' => 'nullable|image',
            'deskripsi' => 'nullable|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'jumlah_halaman' => 'nullable|integer|min:1',
            'stok' => 'nullable|integer|min:0'
        ]);

        $data = $request->except('kategori_ids');

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        $book = Book::create($data);
        
        // Attach categories
        $book->kategoris()->attach($request->kategori_ids);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan! 🎉');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $kategoris = Kategori::all();

        return view('book.edit', compact('book', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'kategori_ids' => 'required|array|min:1',
            'kategori_ids.*' => 'exists:kategori,id',
            'cover' => 'nullable|image',
            'deskripsi' => 'nullable|string',
            'penerbit' => 'nullable|string',
            'tahun_terbit' => 'nullable|integer|min:1900|max:' . date('Y'),
            'jumlah_halaman' => 'nullable|integer|min:1',
            'stok' => 'nullable|integer|min:0'
        ]);

        $data = $request->except('kategori_ids');

        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        $book->update($data);
        
        // Sync categories
        $book->kategoris()->sync($request->kategori_ids);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diupdate! ✨');
    }

    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus');
    }

    // Public methods for non-authenticated users
    public function publicIndex(Request $request)
    {
        $query = Book::with('kategoris')
                     ->withAvg('reviews', 'rating')
                     ->withCount('reviews');

        $search = $request->q;
        $filter = $request->filter;
        $kategori = $request->kategori;

        // Filter by category if provided
        if ($kategori) {
            $query->whereHas('kategoris', function($q) use ($kategori) {
                $q->where('kategori.id', $kategori);
            });
        }

        if ($search) {
            if ($filter == 'penulis') {
                $query->where('penulis', 'like', '%' . $search . '%');
            }
            elseif ($filter == 'kategori') {
                $query->whereHas('kategoris', function ($q) use ($search) {
                    $q->where('nama', 'like', '%' . $search . '%');
                });
            }
            else {
                // default = judul
                $query->where('judul', 'like', '%' . $search . '%');
            }
        }

        $books = $query->latest()->get();
        $kategoris = Kategori::all();
        $selectedKategori = $kategori ? Kategori::find($kategori) : null;

        return view('book.public-index', compact('books', 'kategoris', 'selectedKategori'));
    }

    public function publicShow($id)
    {
        $book = Book::with('kategoris', 'reviews.user')->findOrFail($id);
        return view('book.public-show', compact('book'));
    }
}
