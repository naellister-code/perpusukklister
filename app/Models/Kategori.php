<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'nama'
    ];

    // RELASI KE BUKU (Many-to-Many)
    public function books()
    {
        return $this->belongsToMany(Book::class, 'book_kategori', 'kategori_id', 'book_id')->withTimestamps();
    }
}
