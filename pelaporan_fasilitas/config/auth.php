<?php
// ============================================
// FILE: config/auth.php
// FUNGSI: Proteksi halaman - cek login & role
// ============================================

// Mulai session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi: cek apakah user sudah login
function cekLogin() {
    if (!isset($_SESSION['user_id'])) {
        header('Location: ' . BASE_URL . 'login.php');
        exit();
    }
}

// Fungsi: cek apakah user adalah admin
function cekAdmin() {
    cekLogin();
    if ($_SESSION['role'] !== 'admin') {
        header('Location: ' . BASE_URL . 'user/dashboard.php');
        exit();
    }
}

// Fungsi: cek apakah user adalah user biasa
function cekUser() {
    cekLogin();
    if ($_SESSION['role'] !== 'user') {
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
        exit();
    }
}

// Base URL - sesuaikan dengan nama folder project kamu
define('BASE_URL', '/pelaporan_fasilitas/');
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', BASE_URL . 'assets/uploads/');