<?php
// ============================================
// FILE: layouts/sidebar_admin.php
// FUNGSI: Sidebar navigasi untuk admin
// ============================================

// Ambil nama file saat ini untuk active link
$currentFile = basename($_SERVER['PHP_SELF']);

// Hitung laporan pending untuk badge notifikasi
require_once __DIR__ . '/../config/koneksi.php';
$pendingCount = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Pending'")->fetch_assoc()['c'];
?>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">

    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-logo">🏗️</div>
        <div class="brand-name">LaporFasilitas</div>
        <div class="brand-sub">Panel Administrator</div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">

        <div class="nav-section-label">Menu Utama</div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>admin/dashboard.php"
               class="nav-link <?= $currentFile === 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                Dashboard
            </a>
        </div>

        <div class="nav-section-label">Manajemen Laporan</div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>admin/data_laporan.php"
               class="nav-link <?= $currentFile === 'data_laporan.php' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-data-fill"></i>
                Data Laporan
                <?php if ($pendingCount > 0): ?>
                    <span class="badge-count"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>admin/verifikasi.php"
               class="nav-link <?= $currentFile === 'verifikasi.php' ? 'active' : '' ?>">
                <i class="bi bi-patch-check-fill"></i>
                Verifikasi Laporan
                <?php if ($pendingCount > 0): ?>
                    <span class="badge-count"><?= $pendingCount ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div class="nav-section-label">Manajemen Pengguna</div>

        <div class="nav-item">
            <a href="<?= BASE_URL ?>admin/users.php"
               class="nav-link <?= $currentFile === 'users.php' ? 'active' : '' ?>">
                <i class="bi bi-people-fill"></i>
                Data Pengguna
            </a>
        </div>

    </nav>

    <!-- User Info di bawah sidebar -->
    <div class="sidebar-footer">
        <div style="display:flex;align-items:center;gap:.75rem;margin-bottom:.75rem;">
            <div class="user-avatar" style="width:36px;height:36px;font-size:.8rem;">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'A', 0, 1)) ?>
            </div>
            <div>
                <div style="color:#fff;font-size:.8rem;font-weight:600;line-height:1.2;">
                    <?= htmlspecialchars($_SESSION['nama'] ?? 'Admin') ?>
                </div>
                <div style="color:var(--sidebar-text);font-size:.7rem;">Administrator</div>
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