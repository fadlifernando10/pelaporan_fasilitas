<?php
// ============================================
// FILE: user/profile.php
// FUNGSI: Edit profil user (nama, foto, password)
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

$userId = $_SESSION['user_id'];

// Ambil data user terkini
$user = $conn->query("SELECT * FROM users WHERE id=$userId LIMIT 1")->fetch_assoc();

// Statistik laporan user
$stats = $conn->query(
    "SELECT COUNT(*) as total, SUM(status='Selesai') as selesai
     FROM laporan WHERE user_id=$userId"
)->fetch_assoc();

$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Profil Saya';
$pageIcon  = 'person-circle';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_user.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <div class="mb-4">
                <h5 style="font-weight:800;color:var(--text-primary);margin-bottom:.2rem;">
                    <i class="bi bi-person-circle text-primary me-2"></i>Profil Saya
                </h5>
                <p style="color:var(--text-secondary);font-size:.85rem;margin:0;">
                    Kelola informasi akun dan keamanan kamu.
                </p>
            </div>

            <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipePesan==='success'?'success':'danger' ?> alert-dismissible alert-auto-dismiss d-flex gap-2 mb-3"
                 style="border-radius:var(--radius-md);border:none;font-size:.85rem;align-items:center;">
                <i class="bi bi-<?= $tipePesan==='success'?'check-circle-fill':'x-circle-fill' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row g-3">

                <!-- Avatar + Info -->
                <div class="col-lg-4">
                    <div class="card-modern text-center" style="padding:2rem 1.5rem;">
                        <!-- Avatar Besar -->
                        <div style="position:relative;display:inline-block;margin-bottom:1rem;">
                            <?php if (!empty($user['foto'])): ?>
                            <img src="<?= UPLOAD_URL . htmlspecialchars($user['foto']) ?>"
                                 id="avatarPreview"
                                 style="width:100px;height:100px;border-radius:50%;object-fit:cover;
                                        border:4px solid var(--primary);box-shadow:0 4px 20px rgba(37,99,235,.3);"
                                 alt="Foto profil">
                            <?php else: ?>
                            <div id="avatarPreview"
                                 style="width:100px;height:100px;border-radius:50%;
                                        background:linear-gradient(135deg,#2563eb,#7c3aed);
                                        display:flex;align-items:center;justify-content:center;
                                        margin:0 auto;font-size:2.5rem;color:#fff;font-weight:800;
                                        border:4px solid var(--primary);box-shadow:0 4px 20px rgba(37,99,235,.3);">
                                <?= strtoupper(substr($user['nama'], 0, 1)) ?>
                            </div>
                            <?php endif; ?>
                            <!-- Tombol ganti foto -->
                            <label for="inputFotoProfil"
                                   style="position:absolute;bottom:0;right:0;
                                          width:30px;height:30px;border-radius:50%;
                                          background:var(--primary);color:#fff;
                                          display:flex;align-items:center;justify-content:center;
                                          cursor:pointer;border:2px solid var(--bg-card);
                                          font-size:.75rem;" title="Ganti foto">
                                <i class="bi bi-camera-fill"></i>
                            </label>
                        </div>

                        <div style="font-weight:800;font-size:1.1rem;color:var(--text-primary);margin-bottom:.2rem;">
                            <?= htmlspecialchars($user['nama']) ?>
                        </div>
                        <div style="font-size:.82rem;color:var(--text-muted);margin-bottom:.3rem;">
                            <?= htmlspecialchars($user['email']) ?>
                        </div>
                        <span class="badge-status badge-selesai" style="font-size:.72rem;">👤 Masyarakat</span>

                        <hr style="border-color:var(--border-color);margin:1.25rem 0;">

                        <!-- Stats -->
                        <div class="row g-2">
                            <div class="col-6">
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.75rem;">
                                    <div style="font-size:1.4rem;font-weight:800;color:var(--primary);"><?= $stats['total'] ?></div>
                                    <div style="font-size:.73rem;color:var(--text-muted);">Total Laporan</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:var(--bg-body);border-radius:var(--radius-sm);padding:.75rem;">
                                    <div style="font-size:1.4rem;font-weight:800;color:#22c55e;"><?= $stats['selesai'] ?></div>
                                    <div style="font-size:.73rem;color:var(--text-muted);">Diselesaikan</div>
                                </div>
                            </div>
                        </div>

                        <div style="font-size:.75rem;color:var(--text-muted);margin-top:1rem;">
                            Bergabung: <?= date('d F Y', strtotime($user['created_at'])) ?>
                        </div>
                    </div>
                </div>

                <!-- Form Edit -->
                <div class="col-lg-8">

                    <!-- Form: Edit Info Dasar -->
                    <div class="card-modern mb-3">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-pencil-fill text-primary"></i>
                                Edit Informasi Akun
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <form action="<?= BASE_URL ?>proses/update_profil.php"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  id="formProfil">
                                <input type="hidden" name="aksi" value="profil">

                                <!-- Input foto tersembunyi -->
                                <input type="file" id="inputFotoProfil" name="foto"
                                       accept=".jpg,.jpeg,.png,.webp"
                                       style="display:none;"
                                       onchange="previewFotoProfil(this)">

                                <!-- Nama -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-person-fill me-1"></i>Nama Lengkap <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nama" class="form-control-modern"
                                           value="<?= htmlspecialchars($user['nama']) ?>"
                                           required minlength="3"
                                           placeholder="Nama lengkap kamu">
                                </div>

                                <!-- Email (readonly) -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-envelope-fill me-1"></i>Email
                                    </label>
                                    <input type="email" class="form-control-modern"
                                           value="<?= htmlspecialchars($user['email']) ?>"
                                           readonly
                                           style="opacity:.7;cursor:not-allowed;">
                                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:.25rem;">
                                        Email tidak dapat diubah.
                                    </div>
                                </div>

                                <button type="submit" class="btn-primary-modern" style="padding:.65rem 1.75rem;">
                                    <i class="bi bi-save-fill"></i> Simpan Perubahan
                                </button>
                            </form>
                        </div>
                    </div>

                    <!-- Form: Ubah Password -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-shield-lock-fill text-danger"></i>
                                Ubah Password
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <form action="<?= BASE_URL ?>proses/update_profil.php"
                                  method="POST"
                                  id="formPassword">
                                <input type="hidden" name="aksi" value="password">

                                <!-- Password Lama -->
                                <div class="mb-3">
                                    <label class="form-label-modern">Password Lama <span class="text-danger">*</span></label>
                                    <div style="position:relative;">
                                        <input type="password" name="password_lama" id="pwLama"
                                               class="form-control-modern" required
                                               placeholder="Masukkan password saat ini"
                                               style="padding-right:2.5rem;">
                                        <button type="button" onclick="togglePw('pwLama','iconLama')"
                                                style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
                                                       background:none;border:none;cursor:pointer;color:var(--text-muted);">
                                            <i class="bi bi-eye-fill" id="iconLama"></i>
                                        </button>
                                    </div>
                                </div>

                                <!-- Password Baru -->
                                <div class="mb-3">
                                    <label class="form-label-modern">Password Baru <span class="text-danger">*</span></label>
                                    <div style="position:relative;">
                                        <input type="password" name="password_baru" id="pwBaru"
                                               class="form-control-modern" required
                                               minlength="6"
                                               placeholder="Minimal 6 karakter"
                                               style="padding-right:2.5rem;"
                                               oninput="cekKuatan(this.value)">
                                        <button type="button" onclick="togglePw('pwBaru','iconBaru')"
                                                style="position:absolute;right:.75rem;top:50%;transform:translateY(-50%);
                                                       background:none;border:none;cursor:pointer;color:var(--text-muted);">
                                            <i class="bi bi-eye-fill" id="iconBaru"></i>
                                        </button>
                                    </div>
                                    <!-- Indikator kekuatan -->
                                    <div style="margin-top:.4rem;">
                                        <div style="height:4px;border-radius:4px;background:var(--border-color);overflow:hidden;">
                                            <div id="kuatanBar" style="height:100%;width:0;transition:width .3s,background .3s;border-radius:4px;"></div>
                                        </div>
                                        <div id="kuatanLabel" style="font-size:.73rem;color:var(--text-muted);margin-top:.2rem;"></div>
                                    </div>
                                </div>

                                <!-- Konfirmasi Password -->
                                <div class="mb-4">
                                    <label class="form-label-modern">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                    <input type="password" name="password_konfirmasi" id="pwKonfirm"
                                           class="form-control-modern" required
                                           placeholder="Ulangi password baru">
                                </div>

                                <button type="submit" class="btn-primary-modern"
                                        style="padding:.65rem 1.75rem;background:linear-gradient(135deg,#dc2626,#b91c1c);">
                                    <i class="bi bi-shield-check-fill"></i> Ubah Password
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

<?php
$extraScript = '
<script>
// Preview foto profil
function previewFotoProfil(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    if (file.size > 2 * 1024 * 1024) {
        Swal.fire("File Terlalu Besar", "Foto profil maksimal 2MB.", "error");
        input.value = "";
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById("avatarPreview");
        if (preview.tagName === "IMG") {
            preview.src = e.target.result;
        } else {
            // Ganti div dengan img
            const img = document.createElement("img");
            img.id = "avatarPreview";
            img.src = e.target.result;
            img.style.cssText = "width:100px;height:100px;border-radius:50%;object-fit:cover;border:4px solid var(--primary);box-shadow:0 4px 20px rgba(37,99,235,.3);";
            preview.parentNode.replaceChild(img, preview);
        }
    };
    reader.readAsDataURL(file);
    // Auto-submit form profil
    document.getElementById("formProfil").submit();
}

// Toggle lihat password
function togglePw(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    if (input.type === "password") {
        input.type = "text";
        icon.className = "bi bi-eye-slash-fill";
    } else {
        input.type = "password";
        icon.className = "bi bi-eye-fill";
    }
}

// Cek kekuatan password
function cekKuatan(pw) {
    const bar   = document.getElementById("kuatanBar");
    const label = document.getElementById("kuatanLabel");
    let score   = 0;
    if (pw.length >= 6)  score++;
    if (pw.length >= 10) score++;
    if (/[A-Z]/.test(pw)) score++;
    if (/[0-9]/.test(pw)) score++;
    if (/[^A-Za-z0-9]/.test(pw)) score++;
    const levels = [
        {w:"0%",  color:"#ef4444", label:""},
        {w:"20%", color:"#ef4444", label:"Sangat Lemah"},
        {w:"40%", color:"#f97316", label:"Lemah"},
        {w:"60%", color:"#eab308", label:"Cukup"},
        {w:"80%", color:"#22c55e", label:"Kuat"},
        {w:"100%",color:"#16a34a", label:"Sangat Kuat"},
    ];
    bar.style.width   = levels[score].w;
    bar.style.background = levels[score].color;
    label.textContent = levels[score].label;
    label.style.color = levels[score].color;
}

// Validasi form password
document.getElementById("formPassword").addEventListener("submit", function(e) {
    const baru    = document.getElementById("pwBaru").value;
    const konfirm = document.getElementById("pwKonfirm").value;
    if (baru !== konfirm) {
        e.preventDefault();
        Swal.fire("Password Tidak Cocok", "Password baru dan konfirmasi harus sama.", "error");
    }
});
</script>
';
include '../layouts/footer.php';
?>