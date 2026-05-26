<?php
// ============================================
// FILE: admin/data_laporan.php
// FUNGSI: Tabel semua laporan dengan DataTables, filter, hapus
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekAdmin();

// Hapus laporan
if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $hapusId = (int)$_GET['hapus'];
    // Ambil nama foto untuk dihapus dari server
    $foto = $conn->query("SELECT foto FROM laporan WHERE id=$hapusId")->fetch_assoc()['foto'];
    if ($foto && file_exists(UPLOAD_PATH . $foto)) {
        unlink(UPLOAD_PATH . $foto);
    }
    $conn->query("DELETE FROM laporan WHERE id=$hapusId");
    $_SESSION['pesan'] = 'Laporan berhasil dihapus!';
    $_SESSION['tipe']  = 'success';
    header('Location: ' . BASE_URL . 'admin/data_laporan.php');
    exit();
}

// Ambil semua laporan beserta nama user
$laporan = $conn->query(
    "SELECT l.*, u.nama as nama_user
     FROM laporan l
     JOIN users u ON l.user_id = u.id
     ORDER BY l.tanggal DESC"
);

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Data Laporan';
$pageIcon  = 'clipboard2-data-fill';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_admin.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipePesan==='success'?'success':'danger' ?> alert-auto-dismiss alert-dismissible d-flex align-items-center gap-2 mb-3"
                 style="border-radius:var(--radius-md);border:none;font-size:.85rem;">
                <i class="bi bi-<?= $tipePesan==='success'?'check-circle-fill':'x-circle-fill' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-clipboard2-data-fill text-primary"></i>
                        Semua Data Laporan
                    </div>
                    <!-- Filter status cepat -->
                    <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                        <select id="filterStatus" class="form-control-modern" style="width:auto;padding:.4rem .75rem;font-size:.8rem;">
                            <option value="">Semua Status</option>
                            <option value="Pending">Pending</option>
                            <option value="Diproses">Diproses</option>
                            <option value="Selesai">Selesai</option>
                            <option value="Ditolak">Ditolak</option>
                        </select>
                    </div>
                </div>
                <div class="card-body-modern p-0">
                    <div class="table-responsive p-3">
                        <table id="tblLaporan" class="table-modern" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pelapor</th>
                                    <th>Kategori</th>
                                    <th>Deskripsi</th>
                                    <th>Foto</th>
                                    <th>Lokasi</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; while ($row = $laporan->fetch_assoc()): ?>
                                <tr>
                                    <td style="font-weight:600;color:var(--text-muted);font-size:.8rem;"><?= $no++ ?></td>
                                    <td>
                                        <div style="font-weight:600;font-size:.84rem;"><?= htmlspecialchars($row['nama_user']) ?></div>
                                        <div style="font-size:.75rem;color:var(--text-muted);">#<?= $row['id'] ?></div>
                                    </td>
                                    <td>
                                        <span style="font-size:.82rem;"><?= htmlspecialchars($row['kategori']) ?></span>
                                    </td>
                                    <td style="max-width:200px;">
                                        <div style="font-size:.82rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:180px;"
                                             title="<?= htmlspecialchars($row['deskripsi']) ?>">
                                            <?= htmlspecialchars($row['deskripsi']) ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php if ($row['foto']): ?>
                                        <img src="<?= UPLOAD_URL . htmlspecialchars($row['foto']) ?>"
                                             style="width:50px;height:40px;object-fit:cover;border-radius:6px;cursor:pointer;"
                                             onclick="Swal.fire({imageUrl:'<?= UPLOAD_URL . htmlspecialchars($row['foto']) ?>',imageWidth:600,showConfirmButton:false})"
                                             alt="foto">
                                        <?php else: ?>
                                        <span style="color:var(--text-muted);font-size:.75rem;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td style="font-size:.8rem;max-width:120px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                        <?= htmlspecialchars($row['alamat'] ?: '-') ?>
                                    </td>
                                    <td style="font-size:.8rem;white-space:nowrap;">
                                        <?= date('d M Y H:i', strtotime($row['tanggal'])) ?>
                                    </td>
                                    <td>
                                        <?php
                                        $s = $row['status'];
                                        $kelas = ['Pending'=>'pending','Diproses'=>'diproses','Selesai'=>'selesai','Ditolak'=>'ditolak'];
                                        ?>
                                        <span class="badge-status badge-<?= $kelas[$s] ?? '' ?>"><?= $s ?></span>
                                    </td>
                                    <td>
                                        <div style="display:flex;gap:.35rem;">
                                            <a href="<?= BASE_URL ?>admin/verifikasi.php?id=<?= $row['id'] ?>"
                                               class="btn-primary-modern"
                                               style="padding:.3rem .65rem;font-size:.75rem;"
                                               title="Ubah Status">
                                                <i class="bi bi-pencil-fill"></i>
                                            </a>
                                            <button onclick="confirmDelete('<?= BASE_URL ?>admin/data_laporan.php?hapus=<?= $row['id'] ?>','Laporan #<?= $row['id'] ?>')"
                                                    style="background:#fee2e2;color:#dc2626;border:none;padding:.3rem .65rem;border-radius:6px;cursor:pointer;font-size:.75rem;">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php
$extraScript = '
<script>
$(document).ready(function() {
    const table = $("#tblLaporan").DataTable({
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_ laporan",
            paginate: { previous: "‹", next: "›" },
            emptyTable: "Tidak ada data laporan"
        },
        order: [[6, "desc"]],
        pageLength: 10,
        columnDefs: [{ orderable: false, targets: [4, 8] }]
    });

    // Filter status dari dropdown custom
    $("#filterStatus").on("change", function() {
        table.column(7).search(this.value).draw();
    });
});
</script>
';
include '../layouts/footer.php';
?>