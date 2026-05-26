<?php
// ============================================
// FILE: proses/login.php
// FUNGSI: Memproses form login
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';

// Hanya terima POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'login.php');
    exit();
}

// Ambil & sanitasi input
$email    = trim($_POST['email']    ?? '');
$password = trim($_POST['password'] ?? '');

// Validasi tidak boleh kosong
if (empty($email) || empty($password)) {
    $_SESSION['pesan'] = 'Email dan password wajib diisi!';
    $_SESSION['tipe']  = 'warning';
    header('Location: ' . BASE_URL . 'login.php');
    exit();
}

// Cari user berdasarkan email (prepared statement untuk keamanan)
$stmt = $conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();
$user   = $result->fetch_assoc();
$stmt->close();

// Verifikasi password dengan password_verify (bcrypt)
if ($user && password_verify($password, $user['password'])) {
    // Login berhasil — simpan data ke session
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama']    = $user['nama'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['role']    = $user['role'];
    $_SESSION['foto']    = $user['foto'];

    $_SESSION['pesan'] = 'Selamat datang, ' . $user['nama'] . '!';
    $_SESSION['tipe']  = 'success';

    // Redirect berdasarkan role
    if ($user['role'] === 'admin') {
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
    } else {
        header('Location: ' . BASE_URL . 'user/dashboard.php');
    }
    exit();

} else {
    // Login gagal
    $_SESSION['pesan'] = 'Email atau password salah!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'login.php');
    exit();
}