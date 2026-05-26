<?php
// ============================================
// FILE: layouts/navbar.php
// FUNGSI: Topbar - header atas halaman admin/user
// Variabel yang dibutuhkan: $pageTitle, $pageIcon
// ============================================
?>
<div class="topbar">
    <div class="topbar-left">
        <!-- Tombol toggle sidebar (muncul di mobile) -->
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="bi bi-list"></i>
        </button>
        <div class="page-title">
            <?= isset($pageIcon) ? "<i class='bi bi-$pageIcon me-2 text-primary'></i>" : '' ?>
            <?= $pageTitle ?? 'Dashboard' ?>
        </div>
    </div>
    <div class="topbar-right">
        <!-- Tombol Dark Mode -->
        <button class="topbar-btn" id="darkModeToggle" title="Toggle Dark Mode">
            <i class="bi bi-moon-fill" id="darkModeIcon"></i>
        </button>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <!-- Notifikasi (admin only) -->
        <button class="topbar-btn" onclick="window.location='<?= BASE_URL ?>admin/verifikasi.php'" title="Laporan Masuk">
            <i class="bi bi-bell-fill"></i>
            <span class="notif-badge"></span>
        </button>
        <?php endif; ?>

        <!-- Dropdown User -->
        <div class="dropdown">
            <div class="user-avatar dropdown-toggle" data-bs-toggle="dropdown" id="userDropdown"
                 style="cursor:pointer;" title="Menu Akun">
                <?php if (!empty($_SESSION['foto'])): ?>
                    <img src="<?= UPLOAD_URL . htmlspecialchars($_SESSION['foto']) ?>" alt="foto">
                <?php else: ?>
                    <?= strtoupper(substr($_SESSION['nama'] ?? '?', 0, 1)) ?>
                <?php endif; ?>
            </div>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0"
                style="min-width:200px;border-radius:var(--radius-md);background:var(--bg-card);">
                <li>
                    <div class="px-3 py-2 border-bottom" style="border-color:var(--border-color)!important;">
                        <div style="font-weight:700;font-size:.85rem;color:var(--text-primary)">
                            <?= htmlspecialchars($_SESSION['nama'] ?? '') ?>
                        </div>
                        <div style="font-size:.75rem;color:var(--text-muted)">
                            <?= htmlspecialchars($_SESSION['email'] ?? '') ?>
                        </div>
                    </div>
                </li>
                <?php if ($_SESSION['role'] === 'user'): ?>
                <li>
                    <a class="dropdown-item py-2" href="<?= BASE_URL ?>user/profile.php"
                       style="color:var(--text-primary);font-size:.85rem;">
                        <i class="bi bi-person me-2"></i>Profil Saya
                    </a>
                </li>
                <?php endif; ?>
                <li>
                    <a class="dropdown-item py-2" href="#" onclick="confirmLogout(event)"
                       style="color:var(--danger);font-size:.85rem;">
                        <i class="bi bi-box-arrow-left me-2"></i>Keluar
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>