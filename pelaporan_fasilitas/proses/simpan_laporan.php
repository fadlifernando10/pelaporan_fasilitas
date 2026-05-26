<?php
// ============================================
// FILE: proses/simpan_laporan.php
// FUNGSI: Memproses & menyimpan laporan baru
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';

// Proteksi: hanya user yang login
cekLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'user/buat_laporan.php');
    exit();
}

$userId    = $_SESSION['user_id'];
$kategori  = trim($_POST['kategori']  ?? '');
$deskripsi = trim($_POST['deskripsi'] ?? '');
$latitude  = trim($_POST['latitude']  ?? '');
$longitude = trim($_POST['longitude'] ?? '');
$alamat    = trim($_POST['alamat']    ?? '');

// ---- Validasi ----
if (empty($kategori) || empty($deskripsi)) {
    $_SESSION['pesan'] = 'Kategori dan deskripsi wajib diisi!';
    $_SESSION['tipe']  = 'warning';
    header('Location: ' . BASE_URL . 'user/buat_laporan.php');
    exit();
}

// Validasi kategori
$kategoriValid = ['Jalan Rusak','Trotoar Rusak','Lampu Jalan Mati','Drainase Tersumbat','Bangku Taman Rusak','Halte Rusak'];
if (!in_array($kategori, $kategoriValid)) {
    $_SESSION['pesan'] = 'Kategori tidak valid!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'user/buat_laporan.php');
    exit();
}

// ---- Upload Foto ----
$namaFoto = null;

if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
    $file     = $_FILES['foto'];
    $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed  = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array($ekstensi, $allowed)) {
        $_SESSION['pesan'] = 'Format foto tidak didukung! Gunakan JPG, PNG, GIF, atau WEBP.';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/buat_laporan.php');
        exit();
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        $_SESSION['pesan'] = 'Ukuran foto maksimal 5MB!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/buat_laporan.php');
        exit();
    }

    // Generate nama unik untuk menghindari konflik
    $namaFoto = 'laporan_' . $userId . '_' . time() . '.' . $ekstensi;
    $uploadDir = UPLOAD_PATH;

    // Buat folder jika belum ada
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $namaFoto)) {
        $_SESSION['pesan'] = 'Gagal mengupload foto!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/buat_laporan.php');
        exit();
    }
}

// ---- Simpan ke Database ----
$stmt = $conn->prepare(
    "INSERT INTO laporan (user_id, kategori, deskripsi, foto, latitude, longitude, alamat)
     VALUES (?, ?, ?, ?, ?, ?, ?)"
);
$stmt->bind_param(
    'isssdds',
    $userId, $kategori, $deskripsi, $namaFoto,
    $latitude, $longitude, $alamat
);

if ($stmt->execute()) {
    $laporanId = $stmt->insert_id;
    $_SESSION['pesan'] = 'Laporan berhasil dikirim! Kami akan segera memproses laporan kamu.';
    $_SESSION['tipe']  = 'success';
    header('Location: ' . BASE_URL . 'user/detail_laporan.php?id=' . $laporanId);
} else {
    $_SESSION['pesan'] = 'Gagal menyimpan laporan! Silakan coba lagi.';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'user/buat_laporan.php');
}

$stmt->close();
exit();