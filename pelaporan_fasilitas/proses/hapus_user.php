<?php
// ============================================
// FILE: proses/hapus_user.php
// FUNGSI: Admin menghapus user dari database
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekAdmin();

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

// Jangan hapus diri sendiri atau akun admin
if ($id <= 0 || $id === (int)$_SESSION['user_id']) {
    $_SESSION['pesan'] = 'Aksi tidak diizinkan!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit();
}

// Cek apakah user ada dan bukan admin
$user = $conn->query("SELECT * FROM users WHERE id=$id LIMIT 1")->fetch_assoc();
if (!$user) {
    $_SESSION['pesan'] = 'User tidak ditemukan!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit();
}
if ($user['role'] === 'admin') {
    $_SESSION['pesan'] = 'Tidak dapat menghapus akun admin!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit();
}

// Hapus foto profil jika ada
if ($user['foto'] && file_exists(UPLOAD_PATH . $user['foto'])) {
    unlink(UPLOAD_PATH . $user['foto']);
}

// Hapus user (laporan akan terhapus otomatis via CASCADE)
$stmt = $conn->prepare("DELETE FROM users WHERE id=?");
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    $_SESSION['pesan'] = 'User ' . htmlspecialchars($user['nama']) . ' berhasil dihapus.';
    $_SESSION['tipe']  = 'success';
} else {
    $_SESSION['pesan'] = 'Gagal menghapus user!';
    $_SESSION['tipe']  = 'error';
}

header('Location: ' . BASE_URL . 'admin/users.php');
exit();