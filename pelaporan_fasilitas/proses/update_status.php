<?php
// ============================================
// FILE: proses/update_status.php
// FUNGSI: Admin mengubah status laporan
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';

// Hanya admin
cekAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/data_laporan.php');
    exit();
}

$id     = (int)($_POST['id']     ?? 0);
$status = trim($_POST['status']  ?? '');

$statusValid = ['Pending', 'Diproses', 'Selesai', 'Ditolak'];

if ($id <= 0 || !in_array($status, $statusValid)) {
    $_SESSION['pesan'] = 'Data tidak valid!';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'admin/data_laporan.php');
    exit();
}

$stmt = $conn->prepare("UPDATE laporan SET status = ? WHERE id = ?");
$stmt->bind_param('si', $status, $id);

if ($stmt->execute()) {
    $_SESSION['pesan'] = 'Status laporan berhasil diubah menjadi: ' . $status;
    $_SESSION['tipe']  = 'success';
} else {
    $_SESSION['pesan'] = 'Gagal mengubah status!';
    $_SESSION['tipe']  = 'error';
}

$stmt->close();
header('Location: ' . BASE_URL . 'admin/data_laporan.php');
exit();