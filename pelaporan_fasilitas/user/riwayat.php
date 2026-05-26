<?php
// ============================================
// FILE: user/riwayat.php
// FUNGSI: Riwayat semua laporan milik user
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

$userId = $_SESSION['user_id'];

// Ambil semua laporan milik user ini
$laporan = $conn->query(
    "SELECT * FROM laporan WHERE user_id=$userId ORDER BY tanggal DESC"
);

// Statistik ringkasan
$stats = $conn->query(
    "SELECT
        COUNT(*) as total,
        SUM(status='Pending') as pending,
        SUM(status='Diproses') as diproses,
        SUM(status='Selesai') as selesai,
        SUM(status='Ditolak') as ditolak
     FROM laporan WHERE user_id=$userId"
)->fetch_assoc();

$pageTitle = 'Riwayat Laporan';
$pageIcon  = 'clock-history';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_user.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <!-- Page Header -->
            <div class="mb-4">
                <h5 style="font-weight:800;color:var(--text-primary);margin-bottom:.2rem;">
                    <i class="bi bi-clock-history text-primary me-2"></i>Riwayat Laporan Saya
                </h5>
                <p style="color:var(--text-secondary);font-size:.85rem;margin:0;">
                    Semua laporan yang telah kamu kirimkan.
                </p>
            </div>

            <!-- Stat Cards Mini -->
            <div class="row g-2 mb-4">
                <div class="col-6 col-md">
                    <div class="stat-card blue" style="padding:1rem;">
                        <div class="stat-value" style="font-size:1.5rem;"><?= $stats['total'] ?></div>
                        <div class="stat-label">Total</div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-card orange" style="padding:1rem;">
                        <div class="stat-value" style="font-size:1.5rem;"><?= $stats['pending'] ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-card purple" style="padding:1rem;">
                        <div class="stat-value" style="font-size:1.5rem;"><?= $stats['diproses'] ?></div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-card green" style="padding:1rem;">
                        <div class="stat-value" style="font-size:1.5rem;"><?= $stats['selesai'] ?></div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="col-6 col-md">
                    <div class="stat-card red" style="padding:1rem;">
                        <div class="stat-value" style="font-size:1.5rem;"><?= $stats['ditolak'] ?></div>
                        <div class="stat-label">Ditolak</div>
                    </div>
                </div>
            </div>

            <!-- Tabel Riwayat -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-table text-primary"></i>
                        Daftar Laporan
                    </div>
                    <a href="<?= BASE_URL ?>user/buat_laporan.php" class="btn-primary-modern" style="font-size:.8rem;padding:.45rem .9rem;">
                        <i class="bi bi-plus-lg"></i> Laporan Baru
                    </a>
                </div>
                <div class="card-body-modern">
                    <div class="table-responsive">
                        <table id="tabelRiwayat" class="table-modern" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                while ($row = $laporan->fetch_assoc()):
                                    $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                                    $katIkon = [
                                        'Jalan Rusak'=>'🛣️','Trotoar Rusak'=>'🚶',
                                        'Lampu Jalan Mati'=>'💡','Drainase Tersumbat'=>'🌊',
                                        'Bangku Taman Rusak'=>'🪑','Halte Rusak'=>'🚏'
                                    ];
                                ?>
                                <tr>
                                    <td style="font-weight:600;font-size:.8rem;color:var(--text-muted);">#<?= $no++ ?></td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:.4rem;">
                                            <span style="font-size:1rem;"><?= $katIkon[$row['kategori']] ?? '📋' ?></span>
                                            <span style="font-weight:600;font-size:.83rem;"><?= htmlspecialchars($row['kategori']) ?></span>
                                        </div>
                                    </td>
                                    <td style="max-width:200px;">
                                        <div style="font-size:.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--text-secondary);">
                                            <?= htmlspecialchars($row['deskripsi']) ?>
                                        </div>
                                    </td>
                                    <td style="font-size:.8rem;color:var(--text-muted);max-width:150px;">
                                        <div style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                            <?= htmlspecialchars($row['alamat'] ?: ($row['latitude'] ? '📍 '.$row['latitude'].', '.$row['longitude'] : '-')) ?>
                                        </div>
                                    </td>
                                    <td style="font-size:.8rem;white-space:nowrap;">
                                        <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                        <div style="font-size:.72rem;color:var(--text-muted);"><?= date('H:i', strtotime($row['tanggal'])) ?> WIB</div>
                                    </td>
                                    <td>
                                        <span class="badge-status badge-<?= $kelas[$row['status']] ?? 'pending' ?>">
                                            <?= $row['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>user/detail_laporan.php?id=<?= $row['id'] ?>"
                                           class="btn-primary-modern"
                                           style="padding:.3rem .7rem;font-size:.76rem;">
                                            <i class="bi bi-eye-fill"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($stats['total'] == 0): ?>
                    <div style="text-align:center;padding:3rem;color:var(--text-muted);">
                        <i class="bi bi-inbox" style="font-size:3rem;display:block;margin-bottom:.75rem;"></i>
                        <div style="font-weight:700;font-size:1rem;margin-bottom:.4rem;">Belum ada laporan</div>
                        <div style="font-size:.85rem;margin-bottom:1rem;">Mulai buat laporan pertama kamu!</div>
                        <a href="<?= BASE_URL ?>user/buat_laporan.php" class="btn-primary-modern">
                            <i class="bi bi-plus-circle-fill"></i> Buat Laporan
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$extraScript = '
<script>
$(document).ready(function() {
    if ($("#tabelRiwayat tbody tr").length > 0) {
        $("#tabelRiwayat").DataTable({
            language: {
                url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/id.json"
            },
            pageLength: 10,
            order: [[4, "desc"]],
            columnDefs: [
                { orderable: false, targets: [6] }
            ],
            responsive: true
        });
    }
});
</script>
';
include '../layouts/footer.php';
?>