<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->text('deskripsi')->nullable()->after('kategori_id');
            $table->string('penerbit')->nullable()->after('deskripsi');
            $table->year('tahun_terbit')->nullable()->after('penerbit');
            $table->string('isbn', 20)->nullable()->after('tahun_terbit');
            $table->integer('jumlah_halaman')->nullable()->after('isbn');
            $table->string('bahasa', 20)->default('Indonesia')->after('jumlah_halaman');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn([
                'deskripsi',
                'penerbit',
                'tahun_terbit',
                'isbn',
                'jumlah_halaman',
                'bahasa'
            ]);
        });
    }
};
