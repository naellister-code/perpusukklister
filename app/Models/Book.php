<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $table = 'books';

    protected $fillable = [
        'judul',
        'penulis',
        'cover',
        'deskripsi',
        'penerbit',
        'tahun_terbit',
        'jumlah_halaman',
        'stok'
    ];

    // RELASI KE KATEGORI (Many-to-Many)
    public function kategoris()
    {
        return $this->belongsToMany(Kategori::class, 'book_kategori', 'book_id', 'kategori_id')->withTimestamps();
    }

    // Backward compatibility - return first category
    public function kategori()
    {
        return $this->kategoris()->first();
    }

    // RELASI KE REVIEW
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }
}
