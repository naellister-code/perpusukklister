# Instalasi Package DomPDF untuk Generate Laporan

## Error yang Terjadi
Ketiga fitur cetak PDF (Laporan Peminjaman, Laporan Data Buku, Laporan Data User) mengalami error karena package `barryvdh/laravel-dompdf` belum terinstall.

## Cara Instalasi

### 1. Install Package via Composer
Jalankan command berikut di terminal:

```bash
composer require barryvdh/laravel-dompdf
```

### 2. Publish Config (Opsional)
Jika ingin customize konfigurasi PDF:

```bash
php artisan vendor:publish --provider="Barryvdh\DomPDF\ServiceProvider"
```

### 3. Clear Cache
Setelah instalasi, clear cache aplikasi:

```bash
php artisan config:clear
php artisan cache:clear
```

## Perbaikan yang Sudah Dilakukan

### 1. LaporanController.php
- ✅ Mengubah `Book::with('kategori')` menjadi `Book::with('kategoris')` (sesuai relasi many-to-many)

### 2. buku_pdf.blade.php
- ✅ Mengubah `{{ $b->kategori->nama ?? '-' }}` menjadi menampilkan multiple kategori
- ✅ Format: `{{ $b->kategoris->pluck('nama')->join(', ') }}`

### 3. peminjaman_pdf.blade.php
- ✅ Sudah benar, tidak ada error

### 4. user_pdf.blade.php
- ✅ Sudah benar, tidak ada error

## Testing Setelah Instalasi

Setelah package terinstall, test ketiga laporan:

1. **Laporan Peminjaman Buku**
   - URL: `/admin/laporan/cetak?type=peminjaman`
   - Menampilkan: Data peminjaman dengan user, buku, tanggal, dan status

2. **Laporan Data Buku**
   - URL: `/admin/laporan/cetak?type=buku`
   - Menampilkan: Judul buku, penulis, dan kategori (multiple)

3. **Laporan Data User**
   - URL: `/admin/laporan/cetak?type=user`
   - Menampilkan: Nama, email, role, dan tanggal daftar

## Catatan Penting

- Package ini memerlukan PHP extension `mbstring` dan `gd` atau `imagick`
- Jika masih error setelah instalasi, pastikan extension tersebut sudah aktif di `php.ini`
- Untuk Windows, uncomment extension di `php.ini`:
  ```
  extension=mbstring
  extension=gd
  ```

## Troubleshooting

### Error: "Class 'Barryvdh\DomPDF\Facade\Pdf' not found"
**Solusi:** Jalankan `composer dump-autoload` dan `php artisan config:clear`

### Error: "Unable to load font"
**Solusi:** Pastikan folder `storage/fonts` writable dengan permission 755

### PDF Tidak Menampilkan Gambar
**Solusi:** Gunakan absolute path untuk gambar atau convert ke base64

### Font Tidak Muncul dengan Benar
**Solusi:** Gunakan font standard seperti Arial, Helvetica, atau Times New Roman
