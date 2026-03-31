<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== MEMBUAT AKUN ADMIN ===\n\n";

// Data admin
$data = [
    'name' => 'Admin Perpustakaan',
    'email' => 'admin@gmail.com',
    'password' => Hash::make('password'),
    'role' => 'admin'
];

// Cek apakah email sudah ada
$existing = User::where('email', $data['email'])->first();
if ($existing) {
    echo "⚠️  User dengan email {$data['email']} sudah ada!\n";
    echo "   ID: {$existing->id}\n";
    echo "   Name: {$existing->name}\n";
    echo "   Role: {$existing->role}\n\n";
    
    // Update role menjadi admin
    $existing->update(['role' => 'admin']);
    echo "✅ Role berhasil diupdate menjadi 'admin'\n";
} else {
    // Buat user baru
    $user = User::create($data);
    echo "✅ Akun admin berhasil dibuat!\n\n";
    echo "   ID: {$user->id}\n";
    echo "   Name: {$user->name}\n";
    echo "   Email: {$user->email}\n";
    echo "   Role: {$user->role}\n";
}

echo "\n=== INFORMASI LOGIN ===\n";
echo "Email: admin@gmail.com\n";
echo "Password: password\n";
echo "\nSilakan login dengan kredensial di atas!\n";
