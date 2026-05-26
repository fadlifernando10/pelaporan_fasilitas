<?php
// ============================================
// FILE: config/koneksi.php
// FUNGSI: Koneksi ke database MySQL
// ============================================

define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // Ganti sesuai MySQL kamu
define('DB_PASS', '');           // Ganti sesuai password MySQL kamu
define('DB_NAME', 'pelaporan_fasilitas');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Cek koneksi
if ($conn->connect_error) {
    die('<div style="font-family:sans-serif;padding:2rem;background:#fee2e2;color:#b91c1c;border-radius:8px;margin:2rem;">
        <strong>❌ Koneksi Database Gagal!</strong><br>
        ' . $conn->connect_error . '<br><br>
        <em>Pastikan XAMPP MySQL sudah berjalan dan database sudah diimport.</em>
    </div>');
}

// Set charset UTF-8 agar karakter Indonesia tidak rusak
$conn->set_charset('utf8mb4');