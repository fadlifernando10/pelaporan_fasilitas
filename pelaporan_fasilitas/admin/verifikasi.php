<?php
// ============================================
// FILE: admin/verifikasi.php
// FUNGSI: Admin verifikasi & ubah status laporan
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekAdmin();

// Ambil laporan berdasarkan ?id= jika ada
$detailLaporan = null;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int)$_GET['id'];
    $res = $conn->query(
        "SELECT l.*, u.nama as nama_user, u.email
         FROM laporan l
         JOIN users u ON l.user_id = u.id
         WHERE l.id = $id LIMIT 1"
    );
    $detailLaporan = $res->fetch_assoc();
}

// Ambil semua laporan pending untuk list verifikasi
$laporanPending = $conn->query(
    "SELECT l.*, u.nama as nama_user
     FROM laporan l
     JOIN users u ON l.user_id = u.id
     WHERE l.status = 'Pending'
     ORDER BY l.tanggal ASC"
);

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Verifikasi Laporan';
$pageIcon  = 'patch-check-fill';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_admin.php'; ?>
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

            <div class="row g-3">

                <!-- Kolom kiri: List laporan pending -->
                <div class="col-lg-4">
                    <div class="card-modern h-100">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-hourglass-split text-warning"></i>
                                Antrian Pending
                            </div>
                            <span class="badge-status badge-pending"><?= $laporanPending->num_rows ?></span>
                        </div>
                        <div class="card-body-modern p-0" style="max-height:600px;overflow-y:auto;">
                            <?php if ($laporanPending->num_rows === 0): ?>
                                <div style="text-align:center;padding:2rem;color:var(--text-muted);">
                                    <i class="bi bi-check-all" style="font-size:2rem;display:block;margin-bottom:.5rem;"></i>
                                    Semua laporan telah ditangani!
                                </div>
                            <?php else: ?>
                            <?php while ($p = $laporanPending->fetch_assoc()): ?>
                            <a href="verifikasi.php?id=<?= $p['id'] ?>"
                               style="display:block;padding:1rem 1.25rem;border-bottom:1px solid var(--border-color);
                                      transition:background .15s;text-decoration:none;
                                      background:<?= (isset($_GET['id']) && $_GET['id'] == $p['id']) ? 'var(--primary-light)' : 'transparent' ?>;">
                                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.3rem;">
                                    <span style="font-weight:700;font-size:.85rem;color:var(--text-primary);">
                                        <?= htmlspecialchars($p['nama_user']) ?>
                                    </span>
                                    <span style="font-size:.72rem;color:var(--text-muted);">
                                        <?= date('d M', strtotime($p['tanggal'])) ?>
                                    </span>
                                </div>
                                <div style="font-size:.8rem;color:var(--primary);font-weight:600;">
                                    <?= htmlspecialchars($p['kategori']) ?>
                                </div>
                                <div style="font-size:.78rem;color:var(--text-secondary);margin-top:.2rem;
                                            overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                    <?= htmlspecialchars($p['deskripsi']) ?>
                                </div>
                            </a>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Kolom kanan: Detail & form ubah status -->
                <div class="col-lg-8">
                    <?php if ($detailLaporan): ?>
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-file-text-fill text-primary"></i>
                                Detail Laporan #<?= $detailLaporan['id'] ?>
                            </div>
                            <?php
                            $s = $detailLaporan['status'];
                            $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                            ?>
                            <span class="badge-status badge-<?= $kelas[$s] ?? '' ?>"><?= $s ?></span>
                        </div>
                        <div class="card-body-modern">

                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.25rem;">Pelapor</div>
                                    <div style="font-weight:700;"><?= htmlspecialchars($detailLaporan['nama_user']) ?></div>
                                    <div style="font-size:.8rem;color:var(--text-secondary);"><?= htmlspecialchars($detailLaporan['email']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.25rem;">Tanggal Laporan</div>
                                    <div style="font-weight:600;"><?= date('d F Y, H:i', strtotime($detailLaporan['tanggal'])) ?> WIB</div>
                                </div>
                                <div class="col-sm-6">
                                    <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.25rem;">Kategori</div>
                                    <div style="font-weight:600;color:var(--primary);"><?= htmlspecialchars($detailLaporan['kategori']) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.25rem;">Koordinat GPS</div>
                                    <div style="font-size:.85rem;">
                                        <?= $detailLaporan['latitude'] ? $detailLaporan['latitude'] . ', ' . $detailLaporan['longitude'] : '-' ?>
                                    </div>
                                </div>
                            </div>

                            <div style="margin-bottom:1rem;">
                                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.3rem;">Deskripsi Kerusakan</div>
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.75rem 1rem;font-size:.875rem;line-height:1.6;">
                                    <?= nl2br(htmlspecialchars($detailLaporan['deskripsi'])) ?>
                                </div>
                            </div>

                            <?php if ($detailLaporan['foto']): ?>
                            <div style="margin-bottom:1rem;">
                                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.3rem;">Foto Kerusakan</div>
                                <img src="<?= UPLOAD_URL . htmlspecialchars($detailLaporan['foto']) ?>"
                                     style="width:100%;max-height:280px;object-fit:cover;border-radius:var(--radius-sm);cursor:pointer;"
                                     onclick="Swal.fire({imageUrl:this.src,imageWidth:800,showConfirmButton:false})"
                                     alt="Foto kerusakan">
                            </div>
                            <?php endif; ?>

                            <?php if ($detailLaporan['latitude']): ?>
                            <div style="margin-bottom:1rem;">
                                <div style="font-size:.75rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:.04em;margin-bottom:.3rem;">Lokasi di Peta</div>
                                <div id="mapVerifikasi" style="height:200px;" class="map-container"></div>
                            </div>
                            <?php endif; ?>

                            <!-- Form ubah status -->
                            <div style="background:var(--bg-body);border-radius:var(--radius-md);padding:1.25rem;">
                                <div style="font-weight:700;font-size:.9rem;margin-bottom:1rem;color:var(--text-primary);">
                                    <i class="bi bi-gear-fill me-2 text-primary"></i>Ubah Status Laporan
                                </div>
                                <form action="<?= BASE_URL ?>proses/update_status.php" method="POST">
                                    <input type="hidden" name="id" value="<?= $detailLaporan['id'] ?>">
                                    <div class="row g-2 align-items-end">
                                        <div class="col-sm-8">
                                            <label class="form-label-modern">Status Baru</label>
                                            <select name="status" class="form-control-modern">
                                                <option value="Pending"  <?= $detailLaporan['status']==='Pending'  ? 'selected':'' ?>>⏳ Pending</option>
                                                <option value="Diproses" <?= $detailLaporan['status']==='Diproses' ? 'selected':'' ?>>⚙️ Diproses</option>
                                                <option value="Selesai"  <?= $detailLaporan['status']==='Selesai'  ? 'selected':'' ?>>✅ Selesai</option>
                                                <option value="Ditolak"  <?= $detailLaporan['status']==='Ditolak'  ? 'selected':'' ?>>❌ Ditolak</option>
                                            </select>
                                        </div>
                                        <div class="col-sm-4">
                                            <button type="submit" class="btn-primary-modern w-100" style="padding:.65rem;">
                                                <i class="bi bi-check2-all"></i> Simpan
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                        </div>
                    </div>
                    <?php else: ?>
                    <div class="card-modern" style="height:300px;display:flex;align-items:center;justify-content:center;">
                        <div style="text-align:center;color:var(--text-muted);">
                            <i class="bi bi-arrow-left-circle" style="font-size:2.5rem;display:block;margin-bottom:.75rem;"></i>
                            <div style="font-weight:600;">Pilih laporan dari daftar kiri</div>
                            <div style="font-size:.83rem;">untuk melihat detail dan mengubah status</div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

            </div>

        </div>
    </div>
</div>

<?php
$lat = $detailLaporan['latitude']  ?? null;
$lng = $detailLaporan['longitude'] ?? null;
$extraScript = '';
if ($lat && $lng) {
    $extraScript = "
<script>
const map = L.map('mapVerifikasi').setView([$lat, $lng], 15);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '© OpenStreetMap'
}).addTo(map);
const marker = L.marker([$lat, $lng]).addTo(map);
marker.bindPopup('<b>" . addslashes(htmlspecialchars($detailLaporan['kategori'] ?? '')) . "</b><br>" . addslashes(htmlspecialchars($detailLaporan['alamat'] ?? '')) . "').openPopup();
</script>
";
}
include '../layouts/footer.php';
?>