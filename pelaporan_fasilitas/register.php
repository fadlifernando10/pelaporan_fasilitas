<?php
// ============================================
// FILE: register.php
// FUNGSI: Halaman registrasi user baru
// ============================================
session_start();
require_once 'config/auth.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'user/dashboard.php'));
    exit();
}

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — LaporFasilitas</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <script>(function(){const t=localStorage.getItem('fasilitasTheme')||'light';document.documentElement.setAttribute('data-theme',t);})();</script>
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card" style="max-width:480px;">

        <div class="auth-logo">✍️</div>
        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Daftar untuk mulai melaporkan fasilitas rusak</p>

        <form action="proses/register.php" method="POST" id="formRegister">

            <div class="mb-3">
                <label class="auth-label">Nama Lengkap</label>
                <input type="text" name="nama" class="auth-input"
                       placeholder="Nama kamu" required minlength="3"
                       value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="auth-label">Email</label>
                <input type="email" name="email" class="auth-input"
                       placeholder="email@domain.com" required
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>

            <div class="mb-3">
                <label class="auth-label">Password</label>
                <div style="position:relative;">
                    <input type="password" name="password" id="pass1"
                           class="auth-input" placeholder="Min. 6 karakter"
                           required minlength="6">
                    <button type="button" onclick="toggleVis('pass1','icon1')"
                            style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
                                   background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;">
                        <i class="bi bi-eye-fill" id="icon1"></i>
                    </button>
                </div>
            </div>

            <div class="mb-3">
                <label class="auth-label">Konfirmasi Password</label>
                <div style="position:relative;">
                    <input type="password" name="konfirmasi_password" id="pass2"
                           class="auth-input" placeholder="Ulangi password"
                           required minlength="6">
                    <button type="button" onclick="toggleVis('pass2','icon2')"
                            style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
                                   background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer;">
                        <i class="bi bi-eye-fill" id="icon2"></i>
                    </button>
                </div>
                <div id="passMsg" style="font-size:.75rem;margin-top:.3rem;"></div>
            </div>

            <button type="submit" class="auth-btn">
                <i class="bi bi-person-plus-fill me-1"></i> Daftar Sekarang
            </button>

        </form>

        <p class="auth-link">
            Sudah punya akun?
            <a href="login.php">Masuk di sini</a>
        </p>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function toggleVis(inputId, iconId) {
    const inp  = document.getElementById(inputId);
    const icon = document.getElementById(iconId);
    inp.type   = inp.type === 'password' ? 'text' : 'password';
    icon.className = inp.type === 'password' ? 'bi bi-eye-fill' : 'bi bi-eye-slash-fill';
}

// Validasi password match realtime
document.getElementById('pass2').addEventListener('input', function() {
    const p1 = document.getElementById('pass1').value;
    const msg = document.getElementById('passMsg');
    if (this.value === p1) {
        msg.innerHTML = '<span style="color:#4ade80"><i class="bi bi-check-circle"></i> Password cocok</span>';
    } else {
        msg.innerHTML = '<span style="color:#f87171"><i class="bi bi-x-circle"></i> Password tidak cocok</span>';
    }
});

<?php if ($pesan): ?>
Swal.fire({
    title: '<?= $tipePesan === 'error' ? 'Gagal!' : 'Berhasil!' ?>',
    text: '<?= addslashes($pesan) ?>',
    icon: '<?= $tipePesan ?>',
    timer: <?= $tipePesan === 'success' ? 2000 : 4000 ?>,
    showConfirmButton: false
});
<?php endif; ?>
</script>
</body>
</html>