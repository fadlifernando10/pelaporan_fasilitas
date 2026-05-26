<?php
// ============================================
// FILE: layouts/sidebar_user.php
// FUNGSI: Sidebar navigasi untuk user/masyarakat
// ============================================
$currentFile = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">🏗️</div>
        <div class="brand-name">LaporFasilitas</div>
        <div class="brand-sub">Portal Masyarakat</div>
    </div>

    <nav class="sidebar-nav">

        <div class="nav-section-label">Menu</div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>user/dashboard.php"
               class="nav-link <?= $currentFile === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-house-door-fill"></i>
                Beranda
            </a>
        </div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>user/buat_laporan.php"
               class="nav-link <?= $currentFile === 'buat_laporan.php' ? 'active' : '' ?>">
                <i class="bi bi-plus-circle-fill"></i>
                Buat Laporan
            </a>
        </div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>user/riwayat.php"
               class="nav-link <?= $currentFile === 'riwayat.php' ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i>
                Riwayat Laporan
            </a>
        </div>

        <div class="nav-section-label">Akun</div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>user/profile.php"
               class="nav-link <?= $currentFile === 'profile.php' ? 'active' : '' ?>">
                <i class="bi bi-person-circle"></i>
                Profil Saya
            </a>
        </div>

    </nav>

    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
            <div class="user-avatar" style="width:36px;height:36px;font-size:.8rem;overflow:hidden;">
                <?php if (!empty($_SESSION['foto'])): ?>
                    <img src="<?= UPLOAD_URL . htmlspecialchars($_SESSION['foto']) ?>" alt="">
                <?php else: ?>
                    <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div>
                <div style="color:#fff;font-size:.8rem;font-weight:600;line-height:1.2;">
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'User') ?>
                </div>
                <div style="color:var(--sidebar-text);font-size:.7rem;">Masyarakat</div>
            </div>
        </div>
        <a href="<?= BASE_URL ?>proses/logout.php"
           class="nav-link"
           onclick="return confirmLogout(event)">
            <i class="bi bi-box-arrow-left"></i>
            Keluar
        </a>
    </div>

</aside>

<script>
function confirmLogout(e) {
    e.preventDefault();
    Swal.fire({
        title: 'Konfirmasi Logout',
        text: 'Apakah kamu yakin ingin keluar?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2563eb',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Keluar',
        cancelButtonText: 'Batal'
    }).then(result => {
        if (result.isConfirmed) {
            window.location.href = '<?= BASE_URL ?>proses/logout.php';
        }
    });
}
</script>