<?php
// ============================================
// FILE: admin/dashboard.php
// FUNGSI: Dashboard utama admin dengan statistik & grafik
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';

// Proteksi: hanya admin
cekAdmin();

// ---- Ambil data statistik ----
$totalLaporan = $conn->query("SELECT COUNT(*) as c FROM laporan")->fetch_assoc()['c'];
$pending      = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Pending'")->fetch_assoc()['c'];
$diproses     = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Diproses'")->fetch_assoc()['c'];
$selesai      = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Selesai'")->fetch_assoc()['c'];
$ditolak      = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Ditolak'")->fetch_assoc()['c'];
$totalUser    = $conn->query("SELECT COUNT(*) as c FROM users WHERE role='user'")->fetch_assoc()['c'];

// Grafik: laporan per kategori
$perKategori = $conn->query("SELECT kategori, COUNT(*) as total FROM laporan GROUP BY kategori");
$katLabels = []; $katData = [];
while ($row = $perKategori->fetch_assoc()) {
    $katLabels[] = $row['kategori'];
    $katData[]   = $row['total'];
}

// Grafik: laporan 6 bulan terakhir
$perBulan = $conn->query(
    "SELECT DATE_FORMAT(tanggal, '%b %Y') as bulan, COUNT(*) as total
     FROM laporan
     WHERE tanggal >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
     GROUP BY YEAR(tanggal), MONTH(tanggal)
     ORDER BY tanggal ASC"
);
$bulanLabels = []; $bulanData = [];
while ($row = $perBulan->fetch_assoc()) {
    $bulanLabels[] = $row['bulan'];
    $bulanData[]   = $row['total'];
}

// Laporan terbaru 5 data
$laporanTerbaru = $conn->query(
    "SELECT l.*, u.nama FROM laporan l
     JOIN users u ON l.user_id = u.id
     ORDER BY l.tanggal DESC LIMIT 5"
);

// Pesan flash
$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Dashboard Admin';
$pageIcon  = 'grid-1x2-fill';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">

    <?php include '../layouts/sidebar_admin.php'; ?>

    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>

        <div class="page-content">

            <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipePesan === 'success' ? 'success' : 'danger' ?> alert-dismissible alert-auto-dismiss
                         d-flex align-items-center gap-2 mb-3"
                 style="border-radius:var(--radius-md);border:none;font-size:.85rem;">
                <i class="bi bi-<?= $tipePesan === 'success' ? 'check-circle-fill' : 'x-circle-fill' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Sambutan -->
            <div class="mb-4">
                <h5 style="font-weight:800;color:var(--text-primary);margin-bottom:.2rem;">
                    👋 Halo, <?= htmlspecialchars($_SESSION['nama']) ?>!
                </h5>
                <p style="color:var(--text-secondary);font-size:.85rem;margin:0;">
                    Berikut ringkasan laporan fasilitas hari ini.
                </p>
            </div>

            <!-- Stat Cards -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card blue">
                        <div class="stat-icon"><i class="bi bi-clipboard2-data-fill"></i></div>
                        <div class="stat-value"><?= $totalLaporan ?></div>
                        <div class="stat-label">Total Laporan</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card orange">
                        <div class="stat-icon"><i class="bi bi-hourglass-split"></i></div>
                        <div class="stat-value"><?= $pending ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card purple">
                        <div class="stat-icon"><i class="bi bi-gear-fill"></i></div>
                        <div class="stat-value"><?= $diproses ?></div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card green">
                        <div class="stat-icon"><i class="bi bi-check-circle-fill"></i></div>
                        <div class="stat-value"><?= $selesai ?></div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card red">
                        <div class="stat-icon"><i class="bi bi-x-circle-fill"></i></div>
                        <div class="stat-value"><?= $ditolak ?></div>
                        <div class="stat-label">Ditolak</div>
                    </div>
                </div>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="stat-card blue">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <div class="stat-value"><?= $totalUser ?></div>
                        <div class="stat-label">Pengguna</div>
                    </div>
                </div>
            </div>

            <!-- Charts Row -->
            <div class="row g-3 mb-4">
                <!-- Chart: Laporan per Kategori -->
                <div class="col-lg-6">
                    <div class="card-modern h-100">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-pie-chart-fill text-primary"></i>
                                Laporan per Kategori
                            </div>
                        </div>
                        <div class="card-body-modern" style="position:relative;height:280px;">
                            <canvas id="chartKategori"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Chart: Status Donut -->
                <div class="col-lg-6">
                    <div class="card-modern h-100">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-donut text-primary"></i>
                                Distribusi Status
                            </div>
                        </div>
                        <div class="card-body-modern" style="position:relative;height:280px;">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart: Tren Bulanan (full width) -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-graph-up-arrow text-primary"></i>
                                Tren Laporan 6 Bulan Terakhir
                            </div>
                        </div>
                        <div class="card-body-modern" style="height:260px;">
                            <canvas id="chartBulanan"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Laporan Terbaru -->
            <div class="card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-clock-history text-primary"></i>
                        Laporan Terbaru
                    </div>
                    <a href="<?= BASE_URL ?>admin/data_laporan.php" class="btn-outline-modern" style="font-size:.8rem;">
                        Lihat Semua <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body-modern p-0">
                    <div class="table-responsive">
                        <table class="table-modern" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = $laporanTerbaru->fetch_assoc()): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight:600;font-size:.85rem;"><?= htmlspecialchars($row['nama']) ?></div>
                                    </td>
                                    <td style="font-size:.83rem;"><?= htmlspecialchars($row['kategori']) ?></td>
                                    <td style="font-size:.8rem;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <?= htmlspecialchars($row['alamat'] ?: '-') ?>
                                    </td>
                                    <td style="font-size:.8rem;white-space:nowrap;">
                                        <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                    </td>
                                    <td>
                                        <?php
                                        $s = $row['status'];
                                        $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                                        ?>
                                        <span class="badge-status badge-<?= $kelas[$s] ?? 'pending' ?>">
                                            <?= $s ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= BASE_URL ?>admin/verifikasi.php?id=<?= $row['id'] ?>"
                                           class="btn-primary-modern" style="padding:.35rem .75rem;font-size:.78rem;">
                                            <i class="bi bi-pencil-fill"></i> Ubah
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div><!-- end page-content -->
    </div><!-- end main-content -->
</div><!-- end layout-wrapper -->

<?php
$extraScript = '
<script>
const isDark = document.documentElement.getAttribute("data-theme") === "dark";
const gridColor = isDark ? "rgba(255,255,255,.06)" : "rgba(0,0,0,.05)";
const textColor = isDark ? "#94a3b8" : "#64748b";

// ---- Chart: Per Kategori ----
new Chart(document.getElementById("chartKategori"), {
    type: "bar",
    data: {
        labels: ' . json_encode($katLabels) . ',
        datasets: [{
            label: "Jumlah Laporan",
            data: ' . json_encode($katData) . ',
            backgroundColor: [
                "rgba(37,99,235,.8)","rgba(124,58,237,.8)",
                "rgba(5,150,105,.8)","rgba(217,119,6,.8)",
                "rgba(220,38,38,.8)","rgba(8,145,178,.8)"
            ],
            borderRadius: 8,
            borderSkipped: false
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: gridColor }, ticks: { color: textColor, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: textColor, font: { size: 11 } } }
        }
    }
});

// ---- Chart: Status Donut ----
new Chart(document.getElementById("chartStatus"), {
    type: "doughnut",
    data: {
        labels: ["Pending","Diproses","Selesai","Ditolak"],
        datasets: [{
            data: [' . $pending . ',' . $diproses . ',' . $selesai . ',' . $ditolak . '],
            backgroundColor: ["#fbbf24","#3b82f6","#10b981","#ef4444"],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: "65%",
        plugins: {
            legend: {
                position: "bottom",
                labels: { color: textColor, padding: 16, font: { size: 12 }, usePointStyle: true }
            }
        }
    }
});

// ---- Chart: Tren Bulanan ----
new Chart(document.getElementById("chartBulanan"), {
    type: "line",
    data: {
        labels: ' . json_encode($bulanLabels) . ',
        datasets: [{
            label: "Jumlah Laporan",
            data: ' . json_encode($bulanData) . ',
            borderColor: "#2563eb",
            backgroundColor: "rgba(37,99,235,.08)",
            fill: true,
            tension: 0.4,
            pointBackgroundColor: "#2563eb",
            pointRadius: 5
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: { grid: { color: gridColor }, ticks: { color: textColor, stepSize: 1 } },
            x: { grid: { display: false }, ticks: { color: textColor } }
        }
    }
});
</script>
';
include '../layouts/footer.php';
?>