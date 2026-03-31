# Fitur Alasan Penolakan Peminjaman

## Deskripsi
Fitur ini memungkinkan admin/petugas untuk memberikan alasan ketika menolak permintaan peminjaman buku. Alasan penolakan akan ditampilkan sebagai notifikasi kepada user yang mengajukan peminjaman.

## Cara Kerja

### Untuk Admin/Petugas:
1. Buka halaman "Konfirmasi Peminjaman" atau "Riwayat Peminjaman"
2. Klik tombol "Tolak" pada peminjaman yang ingin ditolak
3. Modal akan muncul meminta input alasan penolakan
4. Masukkan alasan penolakan (maksimal 500 karakter)
5. Klik "Tolak Peminjaman" untuk konfirmasi

### Untuk User:
1. Buka halaman "Data Peminjaman" atau "Riwayat Peminjaman"
2. Jika peminjaman ditolak, akan muncul status "Ditolak" dengan link "Lihat Alasan"
3. Klik "Lihat Alasan" untuk melihat alasan penolakan dalam modal

## Lokasi Fitur

### Halaman yang Menampilkan Alasan Penolakan:
- **Data Peminjaman** (`/peminjaman`) - User dapat melihat alasan penolakan
- **Riwayat Peminjaman** (`/admin/riwayat/peminjaman` atau `/petugas/riwayat/peminjaman`) - Admin/Petugas dan User dapat melihat alasan

### Halaman untuk Menolak dengan Alasan:
- **Konfirmasi Peminjaman** (`/admin/peminjaman/konfirmasi-list` atau `/petugas/peminjaman/konfirmasi-list`)
- **Riwayat Peminjaman** (`/admin/riwayat/peminjaman` atau `/petugas/riwayat/peminjaman`)

## Implementasi Teknis

### Database:
- Kolom `alasan_penolakan` (TEXT, nullable) ditambahkan ke tabel `peminjaman`
- Migration: `2026_03_31_055457_add_alasan_penolakan_to_peminjaman_table.php`

### Controller:
- Method `tolakPeminjaman()` di `PeminjamanController` diupdate untuk menerima dan menyimpan alasan penolakan
- Validasi: alasan wajib diisi, maksimal 500 karakter

### Views:
- Modal input alasan penolakan di halaman konfirmasi dan riwayat
- Modal tampilan alasan penolakan di halaman user
- Button "Lihat Alasan" untuk user yang peminjamannya ditolak

## Contoh Alasan Penolakan:
- "Buku sedang dalam perbaikan"
- "Stok buku habis untuk periode ini"
- "Anda memiliki tunggakan pengembalian buku lain"
- "Buku sedang direservasi untuk acara khusus"
