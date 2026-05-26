<?php
// ============================================
// FILE: user/detail_laporan.php
// FUNGSI: Detail laporan + timeline progress
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

$userId = $_SESSION['user_id'];
$id     = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header('Location: ' . BASE_URL . 'user/riwayat.php');
    exit();
}

// Ambil laporan — pastikan milik user ini
$stmt = $conn->prepare(
    "SELECT l.*, u.nama as nama_user, u.email
     FROM laporan l
     JOIN users u ON l.user_id = u.id
     WHERE l.id = ? AND l.user_id = ?
     LIMIT 1"
);
$stmt->bind_param('ii', $id, $userId);
$stmt->execute();
$laporan = $stmt->get_result()->fetch_assoc();

if (!$laporan) {
    $_SESSION['pesan'] = 'Laporan tidak ditemukan atau bukan milik kamu.';
    $_SESSION['tipe']  = 'error';
    header('Location: ' . BASE_URL . 'user/riwayat.php');
    exit();
}

$pageTitle = 'Detail Laporan #' . $id;
$pageIcon  = 'file-text-fill';

$katIkon = [
    'Jalan Rusak'        => '🛣️',
    'Trotoar Rusak'      => '🚶',
    'Lampu Jalan Mati'   => '💡',
    'Drainase Tersumbat' => '🌊',
    'Bangku Taman Rusak' => '🪑',
    'Halte Rusak'        => '🚏',
];

$statusSteps = ['Pending', 'Diproses', 'Selesai'];
$currentStatus = $laporan['status'];
$isDitolak = ($currentStatus === 'Ditolak');

// Cari index status saat ini
$currentStep = 0;
foreach ($statusSteps as $i => $s) {
    if ($s === $currentStatus) $currentStep = $i;
}
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_user.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <!-- Breadcrumb -->
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:var(--text-muted);margin-bottom:1.25rem;">
                <a href="<?= BASE_URL ?>user/dashboard.php" style="color:var(--primary);text-decoration:none;">Beranda</a>
                <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
                <a href="<?= BASE_URL ?>user/riwayat.php" style="color:var(--primary);text-decoration:none;">Riwayat</a>
                <i class="bi bi-chevron-right" style="font-size:.7rem;"></i>
                <span>Detail #<?= $id ?></span>
            </div>

            <div class="row g-3">

                <!-- Kolom utama -->
                <div class="col-lg-8">

                    <!-- Card Detail Laporan -->
                    <div class="card-modern mb-3">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <span style="font-size:1.3rem;"><?= $katIkon[$laporan['kategori']] ?? '📋' ?></span>
                                <?= htmlspecialchars($laporan['kategori']) ?>
                            </div>
                            <?php
                            $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                            ?>
                            <span class="badge-status badge-<?= $kelas[$currentStatus] ?? 'pending' ?>">
                                <?= $currentStatus ?>
                            </span>
                        </div>
                        <div class="card-body-modern">

                            <!-- Info Grid -->
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.25rem;">ID Laporan</div>
                                    <div style="font-weight:700;font-family:monospace;font-size:1rem;color:var(--primary);">#<?= str_pad($id, 4, '0', STR_PAD_LEFT) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.25rem;">Tanggal Laporan</div>
                                    <div style="font-weight:600;"><?= date('d F Y', strtotime($laporan['tanggal'])) ?></div>
                                    <div style="font-size:.8rem;color:var(--text-muted);"><?= date('H:i', strtotime($laporan['tanggal'])) ?> WIB</div>
                                </div>
                            </div>

                            <!-- Deskripsi -->
                            <div class="mb-3">
                                <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.4rem;">Deskripsi Kerusakan</div>
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:1rem;font-size:.875rem;line-height:1.7;color:var(--text-primary);">
                                    <?= nl2br(htmlspecialchars($laporan['deskripsi'])) ?>
                                </div>
                            </div>

                            <!-- Foto -->
                            <?php if ($laporan['foto']): ?>
                            <div class="mb-3">
                                <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.4rem;">Foto Kerusakan</div>
                                <div style="position:relative;overflow:hidden;border-radius:var(--radius-md);">
                                    <img src="<?= UPLOAD_URL . htmlspecialchars($laporan['foto']) ?>"
                                         alt="Foto laporan"
                                         style="width:100%;max-height:350px;object-fit:cover;cursor:zoom-in;display:block;border-radius:var(--radius-md);"
                                         onclick="Swal.fire({imageUrl:this.src,imageWidth:'90%',showConfirmButton:false,background:'transparent',backdrop:'rgba(0,0,0,.8)'})">
                                    <div style="position:absolute;top:.5rem;right:.5rem;background:rgba(0,0,0,.5);
                                                color:#fff;padding:.25rem .6rem;border-radius:20px;font-size:.72rem;">
                                        <i class="bi bi-zoom-in"></i> Klik untuk perbesar
                                    </div>
                                </div>
                            </div>
                            <?php else: ?>
                            <div class="mb-3">
                                <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.4rem;">Foto Kerusakan</div>
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:2rem;text-align:center;color:var(--text-muted);">
                                    <i class="bi bi-image" style="font-size:2rem;display:block;margin-bottom:.4rem;"></i>
                                    <div style="font-size:.82rem;">Tidak ada foto yang dilampirkan</div>
                                </div>
                            </div>
                            <?php endif; ?>

                            <!-- Lokasi -->
                            <div>
                                <div style="font-size:.73rem;text-transform:uppercase;letter-spacing:.04em;color:var(--text-muted);margin-bottom:.4rem;">Lokasi Kerusakan</div>
                                <?php if ($laporan['alamat']): ?>
                                <div style="display:flex;align-items:flex-start;gap:.5rem;margin-bottom:.5rem;">
                                    <i class="bi bi-geo-alt-fill text-danger flex-shrink-0" style="margin-top:.1rem;"></i>
                                    <span style="font-size:.875rem;"><?= htmlspecialchars($laporan['alamat']) ?></span>
                                </div>
                                <?php endif; ?>
                                <?php if ($laporan['latitude']): ?>
                                <div style="font-size:.78rem;color:var(--text-muted);margin-bottom:.5rem;">
                                    📍 <?= $laporan['latitude'] ?>, <?= $laporan['longitude'] ?>
                                </div>
                                <div id="mapDetail" style="height:220px;" class="map-container"></div>
                                <?php else: ?>
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:1rem;text-align:center;color:var(--text-muted);font-size:.82rem;">
                                    <i class="bi bi-map" style="font-size:1.5rem;display:block;margin-bottom:.3rem;"></i>
                                    Data GPS tidak tersedia
                                </div>
                                <?php endif; ?>
                            </div>

                        </div>
                    </div>

                </div>

                <!-- Kolom kanan: Timeline -->
                <div class="col-lg-4">

                    <!-- Timeline Progress -->
                    <div class="card-modern mb-3">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-activity text-primary"></i>
                                Progress Laporan
                            </div>
                        </div>
                        <div class="card-body-modern">

                            <?php if ($isDitolak): ?>
                            <!-- Status Ditolak -->
                            <div style="text-align:center;padding:1rem 0;">
                                <div style="width:60px;height:60px;background:#fee2e2;border-radius:50%;
                                            display:flex;align-items:center;justify-content:center;
                                            margin:0 auto .75rem;">
                                    <i class="bi bi-x-circle-fill" style="font-size:1.75rem;color:#ef4444;"></i>
                                </div>
                                <div style="font-weight:700;color:#ef4444;margin-bottom:.4rem;">Laporan Ditolak</div>
                                <div style="font-size:.8rem;color:var(--text-muted);">
                                    Laporan ini tidak dapat diproses. Silakan buat laporan baru dengan informasi yang lebih lengkap.
                                </div>
                            </div>
                            <?php else: ?>
                            <!-- Timeline Steps -->
                            <?php
                            $steps = [
                                ['status'=>'Pending',  'icon'=>'hourglass-split', 'label'=>'Laporan Masuk',    'desc'=>'Laporan kamu telah diterima sistem'],
                                ['status'=>'Diproses', 'icon'=>'gear-fill',       'label'=>'Sedang Diproses', 'desc'=>'Tim sedang meninjau & menangani laporan'],
                                ['status'=>'Selesai',  'icon'=>'check-circle-fill','label'=>'Selesai',         'desc'=>'Fasilitas telah diperbaiki'],
                            ];
                            foreach ($steps as $i => $step):
                                $done    = ($i <= $currentStep);
                                $active  = ($step['status'] === $currentStatus);
                                $color   = $done ? '#2563eb' : 'var(--border-color)';
                                $bgColor = $done ? ($active ? '#2563eb' : '#22c55e') : 'var(--bg-body)';
                                if ($active) $bgColor = '#2563eb';
                                elseif ($done) $bgColor = '#22c55e';
                            ?>
                            <div style="display:flex;gap:1rem;<?= $i < count($steps)-1 ? 'margin-bottom:0;' : '' ?>">
                                <div style="display:flex;flex-direction:column;align-items:center;">
                                    <div style="width:38px;height:38px;border-radius:50%;
                                                background:<?= $bgColor ?>;
                                                border:2px solid <?= $done ? $bgColor : 'var(--border-color)' ?>;
                                                display:flex;align-items:center;justify-content:center;
                                                flex-shrink:0;transition:all .3s;">
                                        <i class="bi bi-<?= $step['icon'] ?>"
                                           style="color:<?= $done ? '#fff' : 'var(--text-muted)' ?>;font-size:.9rem;"></i>
                                    </div>
                                    <?php if ($i < count($steps)-1): ?>
                                    <div style="width:2px;flex:1;background:<?= ($i < $currentStep) ? '#22c55e' : 'var(--border-color)' ?>;min-height:30px;margin:.3rem 0;"></div>
                                    <?php endif; ?>
                                </div>
                                <div style="padding-top:.3rem;padding-bottom:1rem;">
                                    <div style="font-weight:700;font-size:.875rem;
                                                color:<?= $active ? 'var(--primary)' : ($done ? 'var(--text-primary)' : 'var(--text-muted)') ?>;">
                                        <?= $step['label'] ?>
                                        <?php if ($active): ?>
                                        <span class="badge-status badge-diproses" style="font-size:.65rem;padding:.15rem .5rem;margin-left:.3rem;">Saat Ini</span>
                                        <?php endif; ?>
                                    </div>
                                    <div style="font-size:.78rem;color:var(--text-muted);margin-top:.15rem;"><?= $step['desc'] ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                            <?php endif; ?>

                        </div>
                    </div>

                    <!-- Aksi -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-lightning-fill text-warning"></i>
                                Aksi
                            </div>
                        </div>
                        <div class="card-body-modern" style="display:flex;flex-direction:column;gap:.6rem;">
                            <a href="<?= BASE_URL ?>user/riwayat.php"
                               class="btn-outline-modern w-100" style="text-align:center;">
                                <i class="bi bi-arrow-left"></i> Kembali ke Riwayat
                            </a>
                            <a href="<?= BASE_URL ?>user/buat_laporan.php"
                               class="btn-primary-modern w-100" style="text-align:center;">
                                <i class="bi bi-plus-circle-fill"></i> Buat Laporan Baru
                            </a>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

<?php
$lat = $laporan['latitude']  ?? null;
$lng = $laporan['longitude'] ?? null;
$extraScript = '';
if ($lat && $lng) {
    $kat  = addslashes(htmlspecialchars($laporan['kategori']));
    $alamat = addslashes(htmlspecialchars($laporan['alamat'] ?? ''));
    $extraScript = "
<script>
const mapD = L.map('mapDetail').setView([$lat, $lng], 16);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(mapD);
L.marker([$lat, $lng]).addTo(mapD)
 .bindPopup('<b>$kat</b><br>$alamat').openPopup();
</script>
";
}
include '../layouts/footer.php';
?>