<?php
// ============================================
// FILE: proses/register.php
// FUNGSI: Memproses form registrasi
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}

$nama    = trim($_POST['nama']                ?? '');
$email   = trim($_POST['email']               ?? '');
$pass    = trim($_POST['password']            ?? '');
$konfirm = trim($_POST['konfirmasi_password'] ?? '');

// ---- Validasi ----
if (empty($nama) || empty($email) || empty($pass)) {
    $_SESSION['pesan'] = 'Semua field wajib diisi!';
    $_SESSION['tipe']  = 'warning';
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['pesan'] = 'Format email tidak valid!';
    $_SESSION['tipe']  = 'warning';
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}

if (strlen($pass) < 6) {
    $_SESSION['pesan'] = 'Password minimal 6 karakter!';
    $_SESSION['tipe']  = 'warning';
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}

if ($pass !== $konfirm) {
    $_SESSION['pesan'] = 'Konfirmasi password tidak cocok!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}

// Cek email sudah terdaftar
$cek = $conn->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
$cek->bind_param('s', $email);
$cek->execute();
$cek->store_result();

if ($cek->num_rows > 0) {
    $_SESSION['pesan'] = 'Email sudah terdaftar! Gunakan email lain.';
    $_SESSION['tipe']  = 'error';
    $cek->close();
    header('Location: ' . BASE_URL . 'register.php');
    exit();
}
$cek->close();

// Hash password dengan bcrypt
$hashPass = password_hash($pass, PASSWORD_DEFAULT);

// Simpan ke database
$stmt = $conn->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'user')");
$stmt->bind_param('sss', $nama, $email, $hashPass);

if ($stmt->execute()) {
    $_SESSION['pesan'] = 'Registrasi berhasil! Silakan login.';
    $_SESSION['tipe']  = 'success';
    header('Location: ' . BASE_URL . 'login.php');
} else {
    $_SESSION['pesan'] = 'Registrasi gagal! Silakan coba lagi.';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'register.php');
}

$stmt->close();
exit();