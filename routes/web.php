<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PetugasController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'landing')->name('landing');
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
});

// Public Books Route
Route::get('/books', [BookController::class, 'publicIndex'])->name('public.books.index');
Route::get('/books/{book}', [BookController::class, 'publicShow'])->name('public.books.show');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| AUTH (GUEST ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/register', [RegisterController::class, 'create'])
        ->name('register');

    Route::post('/register', [RegisterController::class, 'store'])
        ->name('register.store');
});

/*
|--------------------------------------------------------------------------
| LOGOUT (AUTH ONLY)
|--------------------------------------------------------------------------
*/
Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
        ->middleware('role:admin')
        ->name('dashboard.admin');

    Route::get('/dashboard/petugas', [DashboardController::class, 'petugas'])
        ->middleware('role:admin,petugas')
        ->name('dashboard.petugas');

    Route::get('/dashboard/user', [DashboardController::class, 'user'])
        ->middleware('role:user')
        ->name('dashboard.user');

    /*
    |--------------------------------------------------------------------------
    | QUICK PINJAM (SEMUA USER LOGIN)
    |--------------------------------------------------------------------------
    */
    Route::post('/pinjam/{id}', [PeminjamanController::class, 'pinjam'])
        ->name('peminjaman.pinjam');
});

/*
|--------------------------------------------------------------------------
| REVIEW (SEMUA ROLE LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/reviews', [ReviewController::class, 'index'])
        ->name('reviews.index');

    Route::get('/reviews/create', [ReviewController::class, 'create'])
        ->middleware('role:user')
        ->name('reviews.create');

    Route::post('/reviews', [ReviewController::class, 'store'])
        ->middleware('role:user')
        ->name('reviews.store');

    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('reviews.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN + PETUGAS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin,petugas'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('books', BookController::class);
        Route::resource('kategori', KategoriController::class);
        Route::resource('users', UserController::class)->only(['index', 'destroy']);

        /*
        |--------------------------------------------------------------------------
        | LAPORAN
        |--------------------------------------------------------------------------
        */
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])
            ->name('laporan.cetak');

        /*
        |--------------------------------------------------------------------------
        | RIWAYAT & KONFIRMASI
        |--------------------------------------------------------------------------
        */
        Route::get('/peminjaman/konfirmasi',
            [PeminjamanController::class, 'konfirmasiList'])
            ->name('admin.peminjaman.konfirmasi-list');

        Route::get('/riwayat/peminjaman',
            [PeminjamanController::class, 'riwayatPeminjaman'])
            ->name('admin.riwayat.peminjaman');

        Route::get('/riwayat/pengembalian',
            [PeminjamanController::class, 'riwayatPengembalian'])
            ->name('admin.riwayat.pengembalian');

        // Konfirmasi peminjaman dan pengembalian
        Route::post('/peminjaman/{id}/konfirmasi',
            [PeminjamanController::class, 'konfirmasiPeminjaman'])
            ->name('admin.peminjaman.konfirmasi');

        Route::post('/peminjaman/{id}/tolak',
            [PeminjamanController::class, 'tolakPeminjaman'])
            ->name('admin.peminjaman.tolak');

        Route::post('/peminjaman/{id}/konfirmasi-kembali',
            [PeminjamanController::class, 'konfirmasiPengembalian'])
            ->name('admin.peminjaman.konfirmasi-kembali');

        Route::delete('/peminjaman/{id}',
            [PeminjamanController::class, 'destroy'])
            ->name('admin.peminjaman.destroy');
});

/*
|--------------------------------------------------------------------------
| PETUGAS ROUTES (ALIAS FOR ADMIN ROUTES)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:petugas'])
    ->prefix('petugas')
    ->group(function () {
        
        Route::get('/peminjaman/konfirmasi',
            [PeminjamanController::class, 'konfirmasiList'])
            ->name('petugas.peminjaman.konfirmasi-list');

        Route::get('/riwayat/peminjaman',
            [PeminjamanController::class, 'riwayatPeminjaman'])
            ->name('petugas.riwayat.peminjaman');

        Route::get('/riwayat/pengembalian',
            [PeminjamanController::class, 'riwayatPengembalian'])
            ->name('petugas.riwayat.pengembalian');
        
        // Konfirmasi peminjaman dan pengembalian
        Route::post('/peminjaman/{id}/konfirmasi',
            [PeminjamanController::class, 'konfirmasiPeminjaman'])
            ->name('petugas.peminjaman.konfirmasi');

        Route::post('/peminjaman/{id}/tolak',
            [PeminjamanController::class, 'tolakPeminjaman'])
            ->name('petugas.peminjaman.tolak');

        Route::post('/peminjaman/{id}/konfirmasi-kembali',
            [PeminjamanController::class, 'konfirmasiPengembalian'])
            ->name('petugas.peminjaman.konfirmasi-kembali');

        Route::delete('/peminjaman/{id}',
            [PeminjamanController::class, 'destroy'])
            ->name('petugas.peminjaman.destroy');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('petugas', PetugasController::class)
            ->parameters([
                'petugas' => 'petugas'
            ]);
});

/*
|--------------------------------------------------------------------------
| USER ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/books', [BookController::class, 'index'])
        ->name('user.books.index');

    Route::get('/books/{book}', [BookController::class, 'show'])
        ->name('user.books.show');

    /*
    |--------------------------------------------------------------------------
    | PEMINJAMAN
    |--------------------------------------------------------------------------
    */
    Route::resource('peminjaman', PeminjamanController::class)
        ->only(['index', 'create', 'store']);

    Route::post('/peminjaman/{id}/kembali',
        [PeminjamanController::class, 'kembali'])
        ->name('peminjaman.kembali');

    Route::get('/bukti/{id}',
        [PeminjamanController::class, 'bukti'])
        ->name('user.bukti');

    /*
    |--------------------------------------------------------------------------
    | KOLEKSI
    |--------------------------------------------------------------------------
    */
    Route::get('/koleksi', [KoleksiController::class, 'index'])
        ->name('koleksi.index');

    Route::delete('/koleksi/{book}', [KoleksiController::class, 'destroy'])
        ->name('koleksi.destroy');
});

/*
|--------------------------------------------------------------------------
| KOLEKSI STORE (ACCESSIBLE FROM LANDING PAGE)
|--------------------------------------------------------------------------
*/
Route::post('/koleksi/{book}', [KoleksiController::class, 'store'])
    ->name('koleksi.store');
