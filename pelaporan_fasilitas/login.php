<?php
// ============================================
// FILE: login.php
// FUNGSI: Halaman login untuk admin & user
// ============================================
session_start();
require_once 'config/auth.php';

// Jika sudah login, redirect ke dashboard sesuai role
if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit();
}

// Ambil pesan dari session (dari proses/login.php)
$pesan   = $_SESSION['pesan']   ?? '';
$tipePesan = $_SESSION['tipe'] ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — LaporFasilitas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>(function(){const t=localStorage.getItem('fasilitasTheme')||'light';document.documentElement.setAttribute('data-theme',t);})();</script>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">

        <!-- Logo -->
        <div class="auth-logo">🏗️</div>
        <h1 class="auth-title">Selamat Datang</h1>
        <p class="auth-subtitle">Masuk ke akun LaporFasilitas kamu</p>

        <!-- Form Login -->
        <form action="proses/login.php" method="POST" id="formLogin">

            <div class="mb-3">
                <label class="auth-label">Email</label>
                <input type="email" name="email" class="auth-input"
                       placeholder="contoh@email.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="auth-label">Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="inputPassword"
                           class="auth-input" placeholder="Masukkan password" required>
                    <button type="button" id="togglePass"
                            style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
                                   background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;font-size:1rem;">
                        <i class="bi bi-eye-fill" id="togglePassIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="auth-btn">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>

        </form>

        <p class="auth-link">
            Belum punya akun?
            <a href="register.php">Daftar sekarang</a>
        </p>

        <!-- Demo credentials -->
        <div style="margin-top:1.25rem;padding:1rem;background:rgba(255,255,255,.05);border-radius:10px;border:1px solid rgba(255,255,255,.08);">
            <p style="color:rgba(255,255,255,.4);font-size:.72rem;text-align:center;margin-bottom:.5rem;text-transform:uppercase;letter-spacing:.05em;">
                Demo Akun
            </p>
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:.5rem;">
                <button onclick="setDemo('admin@fasilitas.id','password')"
                        style="background:rgba(37,99,235,.2);border:1px solid rgba(37,99,235,.3);color:#60a5fa;
                               border-radius:6px;padding:.4rem;font-size:.75rem;cursor:pointer;font-family:var(--font-main);">
                    👑 Admin
                </button>
                <button onclick="setDemo('budi@email.com','password')"
                        style="background:rgba(124,58,237,.2);border:1px solid rgba(124,58,237,.3);color:#a78bfa;
                               border-radius:6px;padding:.4rem;font-size:.75rem;cursor:pointer;font-family:var(--font-main);">
                    👤 User
                </button>
            </div>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Set demo credentials
function setDemo(email, pass) {
    document.querySelector('[name="email"]').value = email;
    document.getElementById('inputPassword').value = pass;
}

// Toggle show/hide password
document.getElementById('togglePass').addEventListener('click', function() {
    const input = document.getElementById('inputPassword');
    const icon  = document.getElementById('togglePassIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        input.type = 'password';
        icon.className = 'bi bi-eye-fill';
    }
});

// Tampilkan pesan dari session PHP
<?php if ($pesan): ?>
Swal.fire({
    title: '<?= $tipePesan === 'error' ? 'Gagal!' : 'Berhasil!' ?>',
    text: '<?= addslashes($pesan) ?>',
    icon: '<?= $tipePesan ?>',
    timer: 3000,
    showConfirmButton: false
});
<?php endif; ?>
</script>

</body>
</html>