<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Copy existing kategori_id data to pivot table
        $books = DB::table('books')->whereNotNull('kategori_id')->get();
        
        foreach ($books as $book) {
            DB::table('book_kategori')->insert([
                'book_id' => $book->id,
                'kategori_id' => $book->kategori_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
        
        // Remove kategori_id column from books table
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }

    public function down(): void
    {
        // Add back kategori_id column
        Schema::table('books', function (Blueprint $table) {
            $table->foreignId('kategori_id')->nullable()->constrained('kategori')->onDelete('cascade');
        });
        
        // Copy first category from pivot back to books
        $pivotData = DB::table('book_kategori')
            ->select('book_id', DB::raw('MIN(kategori_id) as kategori_id'))
            ->groupBy('book_id')
            ->get();
        
        foreach ($pivotData as $data) {
            DB::table('books')
                ->where('id', $data->book_id)
                ->update(['kategori_id' => $data->kategori_id]);
        }
    }
};
