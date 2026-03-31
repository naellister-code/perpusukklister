# 🔐 AKUN LOGIN PERPUSTAKAAN DIGITAL

## 📋 Daftar Akun yang Tersedia

### 👤 USER (Pengguna Biasa)
```
Email: user@gmail.com
Password: password
Role: user
```
**Akses:**
- Katalog buku
- Peminjaman & pengembalian buku
- Tulis ulasan
- Koleksi pribadi
- Cetak bukti peminjaman

---

### 👨‍💼 PETUGAS
```
Email: petugas@gmail.com
Password: password
Role: petugas
```
**Akses:**
- Kelola buku (CRUD)
- Kelola kategori (CRUD)
- Kelola peminjaman & pengembalian (konfirmasi)
- Cetak laporan (buku, peminjaman)

---

### 👨‍💻 ADMIN
```
Email: admin@gmail.com
Password: password
Role: admin
```
**Akses:**
- Semua fitur petugas +
- Kelola petugas (CRUD)
- Kelola user (view & delete)
- Cetak laporan user

---

## 🚀 Cara Login

### Metode 1: Login Langsung
1. Buka browser dan akses: `http://localhost:8000/login`
2. Masukkan email dan password sesuai role yang diinginkan
3. Klik "Login"
4. Anda akan diarahkan ke dashboard sesuai role

### Metode 2: Dari Landing Page
1. Buka: `http://localhost:8000`
2. Klik tombol "Masuk" atau "Dashboard"
3. Masukkan kredensial
4. Login berhasil

---

## 📍 URL Dashboard

- **Admin**: `http://localhost:8000/dashboard/admin`
- **Petugas**: `http://localhost:8000/dashboard/petugas`
- **User**: `http://localhost:8000/dashboard/user`

---

## 🔧 Troubleshooting

### Jika Login Gagal:
1. Pastikan email dan password benar (case-sensitive)
2. Cek apakah server Laravel sudah running: `php artisan serve`
3. Clear cache: `php artisan cache:clear`
4. Clear session: `php artisan session:clear`

### Jika Redirect Error:
1. Pastikan route sudah benar: `php artisan route:list`
2. Clear config: `php artisan config:clear`
3. Clear view: `php artisan view:clear`

### Reset Password:
Jika lupa password, jalankan script berikut:
```bash
php create_admin.php    # Reset password admin
php create_petugas.php  # Reset password petugas
```

---

## 📝 Catatan Penting

- **Password default**: `password` (untuk semua akun)
- **Ganti password** setelah login pertama kali untuk keamanan
- **Jangan share** kredensial admin ke user biasa
- **Backup database** secara berkala

---

## 🎯 Testing Fitur

### Test sebagai Admin:
1. Login dengan `admin@gmail.com`
2. Coba kelola buku, kategori, petugas, user
3. Coba konfirmasi peminjaman
4. Coba cetak semua laporan (buku, peminjaman, user)

### Test sebagai Petugas:
1. Login dengan `petugas@gmail.com`
2. Coba kelola buku dan kategori
3. Coba konfirmasi peminjaman & pengembalian
4. Coba cetak laporan (buku, peminjaman)

### Test sebagai User:
1. Login dengan `user@gmail.com`
2. Coba browse katalog buku
3. Coba pinjam buku
4. Coba tulis ulasan
5. Coba cetak bukti peminjaman

---

**Last Updated**: {{ date('d F Y') }}
