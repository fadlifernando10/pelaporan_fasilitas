<?php
// ============================================
// FILE: user/dashboard.php
// FUNGSI: Dashboard utama user/masyarakat
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

$userId = $_SESSION['user_id'];

// Statistik laporan milik user ini
$total    = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE user_id=$userId")->fetch_assoc()['c'];
$pending  = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE user_id=$userId AND status='Pending'")->fetch_assoc()['c'];
$diproses = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE user_id=$userId AND status='Diproses'")->fetch_assoc()['c'];
$selesai  = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE user_id=$userId AND status='Selesai'")->fetch_assoc()['c'];

// Laporan terbaru milik user
$laporanTerbaru = $conn->query(
    "SELECT * FROM laporan WHERE user_id=$userId ORDER BY tanggal DESC LIMIT 5"
);

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Beranda';
$pageIcon  = 'house-door-fill';

// Label kategori + icon emoji
$katIkon = [
    'Jalan Rusak'       => '🛣️',
    'Trotoar Rusak'     => '🚶',
    'Lampu Jalan Mati'  => '💡',
    'Drainase Tersumbat'=> '🌊',
    'Bangku Taman Rusak'=> '🪑',
    'Halte Rusak'       => '🚏',
];
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_user.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipePesan==='success'?'success':'danger' ?> alert-auto-dismiss alert-dismissible d-flex gap-2 mb-3"
                 style="border-radius:var(--radius-md);border:none;font-size:.85rem;align-items:center;">
                <i class="bi bi-<?= $tipePesan==='success'?'check-circle-fill':'x-circle-fill' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Sambutan -->
            <div style="background:linear-gradient(135deg,#1e3a8a,#2563eb,#7c3aed);
                        border-radius:var(--radius-xl);padding:1.75rem 2rem;
                        margin-bottom:1.5rem;position:relative;overflow:hidden;">
                <div style="position:absolute;top:-20px;right:-20px;width:120px;height:120px;
                            background:rgba(255,255,255,.08);border-radius:50%;"></div>
                <div style="position:absolute;bottom:-30px;right:60px;width:80px;height:80px;
                            background:rgba(255,255,255,.05);border-radius:50%;"></div>
                <div style="position:relative;z-index:1;">
                    <div style="color:rgba(255,255,255,.7);font-size:.82rem;margin-bottom:.3rem;">
                        Selamat datang kembali 👋
                    </div>
                    <div style="color:#fff;font-size:1.4rem;font-weight:800;margin-bottom:.75rem;">
                        <?= htmlspecialchars($_SESSION['nama']) ?>
                    </div>
                    <a href="<?= BASE_URL ?>user/buat_laporan.php" class="btn-primary-modern"
                       style="background:rgba(255,255,255,.15);backdrop-filter:blur(8px);border:1px solid rgba(255,255,255,.2);
                              padding:.6rem 1.25rem;">
                        <i class="bi bi-plus-circle-fill"></i> Buat Laporan Baru
                    </a>
                </div>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-card blue">
                        <div class="stat-icon"><i class="bi bi-clipboard2-fill"></i></div>
                        <div class="stat-value"><?= $total ?></div>
                        <div class="stat-label">Total Laporan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card orange">
                        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-value"><?= $pending ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card purple">
                        <div class="stat-icon"><i class="bi bi-gear-fill"></i></div>
                        <div class="stat-value"><?= $diproses ?></div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green">
                        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                        <div class="stat-value"><?= $selesai ?></div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
            </div>

            <!-- Laporan Terbaru -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-clock-history text-primary"></i>
                        Laporan Terbaru Saya
                    </div>
                    <a href="<?= BASE_URL ?>user/riwayat.php" class="btn-outline-modern" style="font-size:.8rem;">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body-modern p-0">
                    <?php if ($laporanTerbaru->num_rows === 0): ?>
                    <div style="text-align:center;padding:3rem 2rem;color:var(--text-muted);">
                        <i class="bi bi-inbox" style="font-size:2.5rem;display:block;margin-bottom:.75rem;"></i>
                        <div style="font-weight:600;margin-bottom:.4rem;">Belum ada laporan</div>
                        <div style="font-size:.83rem;">Buat laporan pertama kamu sekarang!</div>
                        <a href="<?= BASE_URL ?>user/buat_laporan.php" class="btn-primary-modern mt-3" style="display:inline-flex;">
                            <i class="bi bi-plus-circle-fill"></i> Buat Laporan
                        </a>
                    </div>
                    <?php else: ?>
                    <?php while ($row = $laporanTerbaru->fetch_assoc()):
                        $s = $row['status'];
                        $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                    ?>
                    <a href="<?= BASE_URL ?>user/detail_laporan.php?id=<?= $row['id'] ?>"
                       style="display:flex;align-items:center;gap:1rem;padding:1rem 1.5rem;
                              border-bottom:1px solid var(--border-color);transition:background .15s;text-decoration:none;">
                        <div style="font-size:1.5rem;width:44px;height:44px;background:var(--bg-body);
                                    border-radius:var(--radius-sm);display:flex;align-items:center;
                                    justify-content:center;flex-shrink:0;">
                            <?= $katIkon[$row['kategori']] ?? '📋' ?>
                        </div>
                        <div style="flex:1;min-width:0;">
                            <div style="font-weight:700;font-size:.875rem;color:var(--text-primary);">
                                <?= htmlspecialchars($row['kategori']) ?>
                            </div>
                            <div style="font-size:.78rem;color:var(--text-secondary);
                                        overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= htmlspecialchars($row['deskripsi']) ?>
                            </div>
                            <div style="font-size:.73rem;color:var(--text-muted);margin-top:.15rem;">
                                <?= date('d M Y, H:i', strtotime($row['tanggal'])) ?>
                            </div>
                        </div>
                        <span class="badge-status badge-<?= $kelas[$s] ?? 'pending' ?>"><?= $s ?></span>
                    </a>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include '../layouts/footer.php'; ?>