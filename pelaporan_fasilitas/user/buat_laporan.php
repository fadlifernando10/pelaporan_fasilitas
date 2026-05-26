<?php
// ============================================
// FILE: user/buat_laporan.php
// FUNGSI: Form untuk membuat laporan baru
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekUser();

// Ambil pesan flash dari session
$pesan     = $_SESSION['pesan'] ?? '';
$tipePesan = $_SESSION['tipe']  ?? '';
unset($_SESSION['pesan'], $_SESSION['tipe']);

$pageTitle = 'Buat Laporan';
$pageIcon  = 'plus-circle-fill';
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
                    <i class="bi bi-plus-circle-fill text-primary me-2"></i>Buat Laporan Baru
                </h5>
                <p style="color:var(--text-secondary);font-size:.85rem;margin:0;">
                    Laporkan fasilitas umum yang rusak di sekitar kamu. Kami akan segera menindaklanjuti.
                </p>
            </div>

            <?php if ($pesan): ?>
            <div class="alert alert-<?= $tipePesan==='success'?'success':'danger' ?> alert-dismissible d-flex gap-2 mb-3"
                 style="border-radius:var(--radius-md);border:none;font-size:.85rem;align-items:center;">
                <i class="bi bi-<?= $tipePesan==='success'?'check-circle-fill':'x-circle-fill' ?>"></i>
                <?= htmlspecialchars($pesan) ?>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row g-3">

                <!-- Form Laporan -->
                <div class="col-lg-8">
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-file-earmark-text-fill text-primary"></i>
                                Formulir Laporan
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <form action="<?= BASE_URL ?>proses/simpan_laporan.php"
                                  method="POST"
                                  enctype="multipart/form-data"
                                  id="formLaporan">

                                <!-- Kategori -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-tag-fill me-1"></i>Kategori Kerusakan <span class="text-danger">*</span>
                                    </label>
                                    <select name="kategori" class="form-control-modern" required id="selectKategori">
                                        <option value="">-- Pilih Kategori --</option>
                                        <option value="Jalan Rusak">🛣️ Jalan Rusak</option>
                                        <option value="Trotoar Rusak">🚶 Trotoar Rusak</option>
                                        <option value="Lampu Jalan Mati">💡 Lampu Jalan Mati</option>
                                        <option value="Drainase Tersumbat">🌊 Drainase Tersumbat</option>
                                        <option value="Bangku Taman Rusak">🪑 Bangku Taman Rusak</option>
                                        <option value="Halte Rusak">🚏 Halte Rusak</option>
                                    </select>
                                </div>

                                <!-- Deskripsi -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-chat-left-text-fill me-1"></i>Deskripsi Kerusakan <span class="text-danger">*</span>
                                    </label>
                                    <textarea name="deskripsi" class="form-control-modern"
                                              rows="4" required
                                              placeholder="Jelaskan kerusakan secara detail. Contoh: Jalan berlubang sedalam 20cm di depan Pasar Baru, berbahaya bagi kendaraan..."
                                              style="resize:vertical;"
                                              minlength="20"></textarea>
                                    <div style="font-size:.75rem;color:var(--text-muted);margin-top:.3rem;">
                                        Minimal 20 karakter. Semakin detail semakin cepat ditangani.
                                    </div>
                                </div>

                                <!-- Upload Foto -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-camera-fill me-1"></i>Foto Kerusakan
                                        <span style="font-weight:400;color:var(--text-muted);"> (Opsional, max 5MB)</span>
                                    </label>
                                    <div id="uploadArea"
                                         style="border:2px dashed var(--border-color);border-radius:var(--radius-md);
                                                padding:2rem;text-align:center;cursor:pointer;transition:all .2s;
                                                background:var(--bg-body);"
                                         onclick="document.getElementById('inputFoto').click()"
                                         ondragover="handleDragOver(event)"
                                         ondragleave="handleDragLeave(event)"
                                         ondrop="handleDrop(event)">
                                        <div id="uploadPlaceholder">
                                            <i class="bi bi-cloud-upload-fill"
                                               style="font-size:2.5rem;color:var(--primary);display:block;margin-bottom:.5rem;"></i>
                                            <div style="font-weight:600;color:var(--text-primary);margin-bottom:.25rem;">
                                                Klik atau Drag & Drop foto di sini
                                            </div>
                                            <div style="font-size:.8rem;color:var(--text-muted);">
                                                Format: JPG, PNG, GIF, WEBP • Maks 5MB
                                            </div>
                                        </div>
                                        <div id="uploadPreview" style="display:none;">
                                            <img id="previewImg" src="" alt="Preview"
                                                 style="max-height:200px;border-radius:var(--radius-sm);object-fit:contain;">
                                            <div id="previewName"
                                                 style="margin-top:.5rem;font-size:.8rem;color:var(--text-secondary);"></div>
                                            <button type="button" onclick="resetFoto(event)"
                                                    style="margin-top:.5rem;font-size:.75rem;color:var(--danger);
                                                           background:none;border:none;cursor:pointer;padding:.25rem .5rem;">
                                                <i class="bi bi-x-circle"></i> Ganti Foto
                                            </button>
                                        </div>
                                    </div>
                                    <input type="file" id="inputFoto" name="foto"
                                           accept=".jpg,.jpeg,.png,.gif,.webp"
                                           style="display:none;"
                                           onchange="previewFoto(this)">
                                </div>

                                <!-- Lokasi GPS -->
                                <div class="mb-3">
                                    <label class="form-label-modern">
                                        <i class="bi bi-geo-alt-fill me-1"></i>Lokasi GPS
                                    </label>
                                    <div class="row g-2 mb-2">
                                        <div class="col-md-5">
                                            <input type="text" name="latitude" id="inputLat"
                                                   class="form-control-modern" readonly
                                                   placeholder="Latitude (otomatis)">
                                        </div>
                                        <div class="col-md-5">
                                            <input type="text" name="longitude" id="inputLng"
                                                   class="form-control-modern" readonly
                                                   placeholder="Longitude (otomatis)">
                                        </div>
                                        <div class="col-md-2">
                                            <button type="button" onclick="ambilLokasi()"
                                                    class="btn-primary-modern w-100" style="padding:.65rem;"
                                                    id="btnGps">
                                                <i class="bi bi-crosshair2"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div id="gpsStatus" style="font-size:.8rem;color:var(--text-muted);"></div>
                                    <!-- Mini Map -->
                                    <div id="mapBuat" style="height:200px;display:none;margin-top:.5rem;" class="map-container"></div>
                                </div>

                                <!-- Alamat -->
                                <div class="mb-4">
                                    <label class="form-label-modern">
                                        <i class="bi bi-house-fill me-1"></i>Alamat / Deskripsi Lokasi
                                    </label>
                                    <input type="text" name="alamat" id="inputAlamat"
                                           class="form-control-modern"
                                           placeholder="Contoh: Jl. Pasar Baru No.5, RT 03/RW 02, Bandung">
                                </div>

                                <!-- Submit -->
                                <div class="d-flex gap-2">
                                    <button type="submit" class="btn-primary-modern" id="btnSubmit"
                                            style="padding:.75rem 2rem;font-size:.9rem;">
                                        <i class="bi bi-send-fill"></i> Kirim Laporan
                                    </button>
                                    <a href="<?= BASE_URL ?>user/dashboard.php"
                                       class="btn-outline-modern"
                                       style="padding:.75rem 1.5rem;font-size:.9rem;">
                                        <i class="bi bi-x-lg"></i> Batal
                                    </a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar Info -->
                <div class="col-lg-4">

                    <!-- Tips -->
                    <div class="card-modern mb-3">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-lightbulb-fill text-warning"></i>
                                Tips Laporan Baik
                            </div>
                        </div>
                        <div class="card-body-modern">
                            <ul style="list-style:none;padding:0;margin:0;font-size:.83rem;color:var(--text-secondary);">
                                <li style="padding:.4rem 0;border-bottom:1px solid var(--border-color);display:flex;gap:.5rem;">
                                    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                    Pilih kategori yang sesuai
                                </li>
                                <li style="padding:.4rem 0;border-bottom:1px solid var(--border-color);display:flex;gap:.5rem;">
                                    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                    Deskripsi detail & jelas
                                </li>
                                <li style="padding:.4rem 0;border-bottom:1px solid var(--border-color);display:flex;gap:.5rem;">
                                    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                    Foto membantu proses verifikasi
                                </li>
                                <li style="padding:.4rem 0;border-bottom:1px solid var(--border-color);display:flex;gap:.5rem;">
                                    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                    Aktifkan GPS untuk lokasi akurat
                                </li>
                                <li style="padding:.4rem 0;display:flex;gap:.5rem;">
                                    <i class="bi bi-check-circle-fill text-success flex-shrink-0"></i>
                                    Tambahkan alamat lengkap
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Kategori Info -->
                    <div class="card-modern">
                        <div class="card-header-modern">
                            <div class="card-title-modern">
                                <i class="bi bi-grid-fill text-primary"></i>
                                Kategori Tersedia
                            </div>
                        </div>
                        <div class="card-body-modern p-0">
                            <?php
                            $kategoriList = [
                                ['icon'=>'🛣️','nama'=>'Jalan Rusak','desc'=>'Lubang, retak, aspal mengelupas'],
                                ['icon'=>'🚶','nama'=>'Trotoar Rusak','desc'=>'Paving retak, berbahaya pejalan kaki'],
                                ['icon'=>'💡','nama'=>'Lampu Jalan Mati','desc'=>'PJU mati, kawasan gelap gulita'],
                                ['icon'=>'🌊','nama'=>'Drainase Tersumbat','desc'=>'Saluran air mampet, potensi banjir'],
                                ['icon'=>'🪑','nama'=>'Bangku Taman Rusak','desc'=>'Bangku patah, tidak bisa digunakan'],
                                ['icon'=>'🚏','nama'=>'Halte Rusak','desc'=>'Atap bocor, dinding retak'],
                            ];
                            foreach ($kategoriList as $k):
                            ?>
                            <div style="display:flex;align-items:center;gap:.75rem;padding:.65rem 1.25rem;
                                        border-bottom:1px solid var(--border-color);">
                                <div style="font-size:1.3rem;width:36px;text-align:center;"><?= $k['icon'] ?></div>
                                <div>
                                    <div style="font-weight:600;font-size:.83rem;color:var(--text-primary);"><?= $k['nama'] ?></div>
                                    <div style="font-size:.75rem;color:var(--text-muted);"><?= $k['desc'] ?></div>
                                </div>
                            </div>
                            <?php endforeach; ?>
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
// ============================================
// PREVIEW FOTO
// ============================================
function previewFoto(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const allowed = ["image/jpeg","image/jpg","image/png","image/gif","image/webp"];
    if (!allowed.includes(file.type)) {
        Swal.fire("Format Salah", "Hanya JPG, PNG, GIF, WEBP yang diizinkan.", "error");
        input.value = "";
        return;
    }
    if (file.size > 5 * 1024 * 1024) {
        Swal.fire("File Terlalu Besar", "Ukuran foto maksimal 5MB.", "error");
        input.value = "";
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById("previewImg").src = e.target.result;
        document.getElementById("previewName").textContent = file.name + " (" + (file.size/1024).toFixed(1) + " KB)";
        document.getElementById("uploadPlaceholder").style.display = "none";
        document.getElementById("uploadPreview").style.display = "block";
    };
    reader.readAsDataURL(file);
}
function resetFoto(e) {
    e.stopPropagation();
    document.getElementById("inputFoto").value = "";
    document.getElementById("uploadPlaceholder").style.display = "block";
    document.getElementById("uploadPreview").style.display = "none";
}
function handleDragOver(e) {
    e.preventDefault();
    document.getElementById("uploadArea").style.borderColor = "#2563eb";
    document.getElementById("uploadArea").style.background = "var(--primary-light)";
}
function handleDragLeave(e) {
    document.getElementById("uploadArea").style.borderColor = "var(--border-color)";
    document.getElementById("uploadArea").style.background = "var(--bg-body)";
}
function handleDrop(e) {
    e.preventDefault();
    handleDragLeave(e);
    const input = document.getElementById("inputFoto");
    input.files = e.dataTransfer.files;
    previewFoto(input);
}

// ============================================
// GPS OTOMATIS
// ============================================
let mapBuat = null;
let markerBuat = null;

function ambilLokasi() {
    const btn = document.getElementById("btnGps");
    const status = document.getElementById("gpsStatus");
    if (!navigator.geolocation) {
        status.innerHTML = \'<span style="color:var(--danger);"><i class="bi bi-x-circle"></i> Browser tidak mendukung GPS.</span>\';
        return;
    }
    btn.innerHTML = \'<i class="bi bi-arrow-repeat spin"></i>\';
    btn.disabled = true;
    status.innerHTML = \'<span style="color:var(--primary);"><i class="bi bi-hourglass-split"></i> Sedang mengambil lokasi...</span>\';

    navigator.geolocation.getCurrentPosition(
        pos => {
            const lat = pos.coords.latitude.toFixed(8);
            const lng = pos.coords.longitude.toFixed(8);
            document.getElementById("inputLat").value = lat;
            document.getElementById("inputLng").value = lng;
            status.innerHTML = \'<span style="color:var(--success);"><i class="bi bi-check-circle-fill"></i> Lokasi berhasil diambil! Akurasi: \' + Math.round(pos.coords.accuracy) + \' meter</span>\';
            btn.innerHTML = \'<i class="bi bi-crosshair2"></i>\';
            btn.disabled = false;

            // Tampilkan mini map
            const mapEl = document.getElementById("mapBuat");
            mapEl.style.display = "block";
            if (!mapBuat) {
                mapBuat = L.map("mapBuat").setView([lat, lng], 16);
                L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
                    attribution: "© OpenStreetMap"
                }).addTo(mapBuat);
                markerBuat = L.marker([lat, lng], {draggable: true}).addTo(mapBuat);
                markerBuat.on("dragend", function(e) {
                    const p = e.target.getLatLng();
                    document.getElementById("inputLat").value = p.lat.toFixed(8);
                    document.getElementById("inputLng").value = p.lng.toFixed(8);
                });
                // Reverse geocode sederhana pakai Nominatim
                fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
                    .then(r => r.json())
                    .then(data => {
                        if (data.display_name && !document.getElementById("inputAlamat").value) {
                            document.getElementById("inputAlamat").value = data.display_name;
                        }
                    }).catch(() => {});
            } else {
                mapBuat.setView([lat, lng], 16);
                markerBuat.setLatLng([lat, lng]);
            }
            markerBuat.bindPopup("📍 Lokasi laporan kamu").openPopup();
        },
        err => {
            let msg = "Gagal mengambil lokasi.";
            if (err.code === 1) msg = "Izin lokasi ditolak. Aktifkan GPS di browser.";
            if (err.code === 2) msg = "Sinyal GPS lemah. Coba di luar ruangan.";
            if (err.code === 3) msg = "Timeout. Coba lagi.";
            status.innerHTML = `<span style="color:var(--danger);"><i class="bi bi-x-circle-fill"></i> ${msg}</span>`;
            btn.innerHTML = \'<i class="bi bi-crosshair2"></i>\';
            btn.disabled = false;
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
    );
}

// ============================================
// SUBMIT FORM
// ============================================
document.getElementById("formLaporan").addEventListener("submit", function(e) {
    const kat = document.getElementById("selectKategori").value;
    const desk = document.querySelector("textarea[name=deskripsi]").value;
    if (!kat) {
        e.preventDefault();
        Swal.fire("Wajib Diisi", "Pilih kategori kerusakan terlebih dahulu.", "warning");
        return;
    }
    if (desk.length < 20) {
        e.preventDefault();
        Swal.fire("Deskripsi Terlalu Pendek", "Deskripsi minimal 20 karakter.", "warning");
        return;
    }
    const btn = document.getElementById("btnSubmit");
    btn.innerHTML = \'<i class="bi bi-hourglass-split"></i> Mengirim...\';
    btn.disabled = true;
});
</script>
<style>.spin{animation:spin .8s linear infinite;}@keyframes spin{to{transform:rotate(360deg);}}</style>
';
include '../layouts/footer.php';
?>