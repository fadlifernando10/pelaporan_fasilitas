<?php
// ============================================
// FILE: proses/update_profil.php
// FUNGSI: Proses update profil (nama, foto, password)
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

$userId = $_SESSION['user_id'];
$aksi   = $_POST['aksi'] ?? '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'user/profile.php');
    exit();
}

// ============================================
// AKSI: Update profil (nama + foto)
// ============================================
if ($aksi === 'profil') {
    $nama = trim($_POST['nama'] ?? '');

    if (strlen($nama) < 3) {
        $_SESSION['pesan'] = 'Nama minimal 3 karakter!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/profile.php');
        exit();
    }

    // Upload foto profil jika ada
    $namaFoto = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $file     = $_FILES['foto'];
        $ekstensi = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed  = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ekstensi, $allowed)) {
            $_SESSION['pesan'] = 'Format foto profil harus JPG, PNG, atau WEBP!';
            $_SESSION['tipe']  = 'error';
            header('Location: ' . BASE_URL . 'user/profile.php');
            exit();
        }
        if ($file['size'] > 2 * 1024 * 1024) {
            $_SESSION['pesan'] = 'Ukuran foto profil maksimal 2MB!';
            $_SESSION['tipe']  = 'error';
            header('Location: ' . BASE_URL . 'user/profile.php');
            exit();
        }

        $namaFoto  = 'profil_' . $userId . '_' . time() . '.' . $ekstensi;
        $uploadDir = UPLOAD_PATH;
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        // Hapus foto lama
        $oldFoto = $conn->query("SELECT foto FROM users WHERE id=$userId")->fetch_assoc()['foto'];
        if ($oldFoto && file_exists($uploadDir . $oldFoto)) {
            unlink($uploadDir . $oldFoto);
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadDir . $namaFoto)) {
            $_SESSION['pesan'] = 'Gagal mengupload foto profil!';
            $_SESSION['tipe']  = 'error';
            header('Location: ' . BASE_URL . 'user/profile.php');
            exit();
        }
    }

    // Update database
    if ($namaFoto) {
        $stmt = $conn->prepare("UPDATE users SET nama=?, foto=? WHERE id=?");
        $stmt->bind_param('ssi', $nama, $namaFoto, $userId);
    } else {
        $stmt = $conn->prepare("UPDATE users SET nama=? WHERE id=?");
        $stmt->bind_param('si', $nama, $userId);
    }

    if ($stmt->execute()) {
        $_SESSION['nama'] = $nama;
        if ($namaFoto) $_SESSION['foto'] = $namaFoto;
        $_SESSION['pesan'] = 'Profil berhasil diperbarui!';
        $_SESSION['tipe']  = 'success';
    } else {
        $_SESSION['pesan'] = 'Gagal memperbarui profil!';
        $_SESSION['tipe']  = 'error';
    }
    header('Location: ' . BASE_URL . 'user/profile.php');
    exit();
}

// ============================================
// AKSI: Ubah Password
// ============================================
if ($aksi === 'password') {
    $pwLama    = $_POST['password_lama']      ?? '';
    $pwBaru    = $_POST['password_baru']      ?? '';
    $pwKonfirm = $_POST['password_konfirmasi'] ?? '';

    // Ambil password saat ini
    $userRow = $conn->query("SELECT password FROM users WHERE id=$userId LIMIT 1")->fetch_assoc();

    if (!password_verify($pwLama, $userRow['password'])) {
        $_SESSION['pesan'] = 'Password lama salah!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/profile.php');
        exit();
    }

    if (strlen($pwBaru) < 6) {
        $_SESSION['pesan'] = 'Password baru minimal 6 karakter!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/profile.php');
        exit();
    }

    if ($pwBaru !== $pwKonfirm) {
        $_SESSION['pesan'] = 'Konfirmasi password tidak cocok!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/profile.php');
        exit();
    }

    $pwHash = password_hash($pwBaru, PASSWORD_BCRYPT);
    $stmt   = $conn->prepare("UPDATE users SET password=? WHERE id=?");
    $stmt->bind_param('si', $pwHash, $userId);

    if ($stmt->execute()) {
        $_SESSION['pesan'] = 'Password berhasil diubah! Silakan login kembali.';
        $_SESSION['tipe']  = 'success';
        // Logout untuk keamanan
        session_destroy();
        header('Location: ' . BASE_URL . 'login.php');
    } else {
        $_SESSION['pesan'] = 'Gagal mengubah password!';
        $_SESSION['tipe']  = 'error';
        header('Location: ' . BASE_URL . 'user/profile.php');
    }
    exit();
}

// Fallback
header('Location: ' . BASE_URL . 'user/profile.php');
exit();