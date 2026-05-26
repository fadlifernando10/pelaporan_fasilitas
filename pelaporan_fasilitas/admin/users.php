<?php
// ============================================
// FILE: admin/users.php
// FUNGSI: Manajemen data pengguna
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekAdmin();

// Hapus user
if (isset($_GET['hapus']) && is_numeric($_GET['hapus'])) {
    $hapusId = (int)$_GET['hapus'];
    // Tidak boleh hapus diri sendiri
    if ($hapusId === (int)$_SESSION['user_id']) {
        $_SESSION['pesan'] = 'Tidak bisa menghapus akun sendiri!';
        $_SESSION['tipe']  = 'error';
    } else {
        $conn->query("DELETE FROM users WHERE id=$hapusId AND role='user'");
        $_SESSION['pesan'] = 'Pengguna berhasil dihapus!';
        $_SESSION['tipe']  = 'success';
    }
    header('Location: ' . BASE_URL . 'admin/users.php');
    exit();
}

$users = $conn->query("SELECT *, (SELECT COUNT(*) FROM laporan WHERE user_id=users.id) as jml_laporan FROM users ORDER BY created_at DESC");

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Data Pengguna';
$pageIcon  = 'people-fill';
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

            <div class="card-modern">
                <div class="card-header-modern">
                    <div class="card-title-modern">
                        <i class="bi bi-people-fill text-primary"></i>
                        Semua Pengguna
                    </div>
                    <span style="font-size:.8rem;color:var(--text-muted);">
                        Total: <?= $users->num_rows ?> akun
                    </span>
                </div>
                <div class="card-body-modern p-0">
                    <div class="table-responsive p-3">
                        <table id="tblUsers" class="table-modern" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Pengguna</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Laporan</th>
                                    <th>Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no=1; while ($u = $users->fetch_assoc()): ?>
                                <tr>
                                    <td style="color:var(--text-muted);font-size:.8rem;"><?= $no++ ?></td>
                                    <td>
                                        <div style="display:flex;align-items:center;gap:.75rem;">
                                            <div class="user-avatar" style="width:36px;height:36px;font-size:.8rem;flex-shrink:0;overflow:hidden;">
                                                <?php if ($u['foto']): ?>
                                                    <img src="<?= UPLOAD_URL . htmlspecialchars($u['foto']) ?>" alt="">
                                                <?php else: ?>
                                                    <?= strtoupper(substr($u['nama'],0,1)) ?>
                                                <?php endif; ?>
                                            </div>
                                            <div style="font-weight:600;font-size:.85rem;"><?= htmlspecialchars($u['nama']) ?></div>
                                        </div>
                                    </td>
                                    <td style="font-size:.83rem;"><?= htmlspecialchars($u['email']) ?></td>
                                    <td>
                                        <span style="
                                            display:inline-block;
                                            padding:.25rem .65rem;
                                            border-radius:20px;
                                            font-size:.75rem;
                                            font-weight:700;
                                            background:<?= $u['role']==='admin' ? 'rgba(37,99,235,.1)' : 'rgba(124,58,237,.1)' ?>;
                                            color:<?= $u['role']==='admin' ? 'var(--primary)' : 'var(--secondary)' ?>;">
                                            <?= $u['role']==='admin' ? '👑 Admin' : '👤 User' ?>
                                        </span>
                                    </td>
                                    <td style="font-weight:700;color:var(--primary);"><?= $u['jml_laporan'] ?></td>
                                    <td style="font-size:.8rem;"><?= date('d M Y', strtotime($u['created_at'])) ?></td>
                                    <td>
                                        <?php if ($u['role'] !== 'admin' && $u['id'] !== $_SESSION['user_id']): ?>
                                        <button onclick="confirmDelete('<?= BASE_URL ?>admin/users.php?hapus=<?= $u['id'] ?>','<?= addslashes($u['nama']) ?>')"
                                                style="background:#fee2e2;color:#dc2626;border:none;padding:.3rem .65rem;border-radius:6px;cursor:pointer;font-size:.75rem;">
                                            <i class="bi bi-trash-fill"></i> Hapus
                                        </button>
                                        <?php else: ?>
                                        <span style="font-size:.75rem;color:var(--text-muted);">—</span>
                                        <?php endif; ?>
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
    $("#tblUsers").DataTable({
        language: {
            search: "Cari:", lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_-_END_ dari _TOTAL_",
            paginate: { previous: "‹", next: "›" }
        },
        order: [[5,"desc"]]
    });
});
</script>';
include '../layouts/footer.php';
?>