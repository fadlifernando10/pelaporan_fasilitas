<?php
// ============================================
// FILE: admin/map.php
// FUNGSI: Peta semua lokasi laporan (Leaflet.js)
// ============================================
session_start();
require_once '../config/koneksi.php';
require_once '../config/auth.php';
cekAdmin();

// Ambil semua laporan yang memiliki koordinat GPS
$laporan = $conn->query(
    "SELECT l.id, l.kategori, l.deskripsi, l.latitude, l.longitude,
            l.alamat, l.status, l.tanggal, l.foto, u.nama as nama_user
     FROM laporan l
     JOIN users u ON l.user_id = u.id
     WHERE l.latitude IS NOT NULL AND l.longitude IS NOT NULL
     ORDER BY l.tanggal DESC"
);

// Statistik untuk info panel
$totalLaporan = $conn->query("SELECT COUNT(*) as c FROM laporan")->fetch_assoc()['c'];
$denganGps    = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE latitude IS NOT NULL")->fetch_assoc()['c'];
$pending      = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Pending'")->fetch_assoc()['c'];
$diproses     = $conn->query("SELECT COUNT(*) as c FROM laporan WHERE status='Diproses'")->fetch_assoc()['c'];

// Siapkan data JSON untuk JavaScript
$markers = [];
while ($row = $laporan->fetch_assoc()) {
    $markers[] = [
        'id'        => $row['id'],
        'kategori'  => $row['kategori'],
        'deskripsi' => mb_substr($row['deskripsi'], 0, 100) . (mb_strlen($row['deskripsi']) > 100 ? '...' : ''),
        'lat'       => (float)$row['latitude'],
        'lng'       => (float)$row['longitude'],
        'alamat'    => $row['alamat'],
        'status'    => $row['status'],
        'tanggal'   => date('d M Y', strtotime($row['tanggal'])),
        'nama_user' => $row['nama_user'],
        'foto'      => $row['foto'] ? UPLOAD_URL . $row['foto'] : null,
        'url'       => BASE_URL . 'admin/verifikasi.php?id=' . $row['id'],
    ];
}
$markersJson = json_encode($markers);

$pageTitle = 'Peta Laporan';
$pageIcon  = 'map-fill';
?>
<?php include '../layouts/header.php'; ?>

<div class="layout-wrapper">
    <?php include '../layouts/sidebar_admin.php'; ?>
    <div class="main-content">
        <?php include '../layouts/navbar.php'; ?>
        <div class="page-content">

            <!-- Page Header -->
            <div class="mb-3">
                <h5 style="font-weight:800;color:var(--text-primary);margin-bottom:.2rem;">
                    <i class="bi bi-map-fill text-primary me-2"></i>Peta Sebaran Laporan
                </h5>
                <p style="color:var(--text-secondary);font-size:.85rem;margin:0;">
                    Visualisasi lokasi semua laporan fasilitas rusak secara realtime.
                </p>
            </div>

            <!-- Stat Mini Row -->
            <div class="row g-2 mb-3">
                <div class="col-6 col-md-3">
                    <div class="stat-card blue" style="padding:.85rem;">
                        <div class="stat-value" style="font-size:1.4rem;"><?= $totalLaporan ?></div>
                        <div class="stat-label">Total Laporan</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card green" style="padding:.85rem;">
                        <div class="stat-value" style="font-size:1.4rem;"><?= $denganGps ?></div>
                        <div class="stat-label">Dengan GPS</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card orange" style="padding:.85rem;">
                        <div class="stat-value" style="font-size:1.4rem;"><?= $pending ?></div>
                        <div class="stat-label">Pending</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-card purple" style="padding:.85rem;">
                        <div class="stat-value" style="font-size:1.4rem;"><?= $diproses ?></div>
                        <div class="stat-label">Diproses</div>
                    </div>
                </div>
            </div>

            <!-- Filter + Legenda -->
            <div class="card-modern mb-3">
                <div class="card-body-modern" style="padding:.85rem 1.25rem;">
                    <div style="display:flex;align-items:center;gap:1rem;flex-wrap:wrap;">
                        <div style="font-weight:600;font-size:.85rem;color:var(--text-primary);">
                            <i class="bi bi-funnel-fill text-primary me-1"></i>Filter Status:
                        </div>
                        <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
                            <button onclick="filterMarker('semua')" class="btn-filter active" id="filter-semua">
                                Semua (<?= $denganGps ?>)
                            </button>
                            <button onclick="filterMarker('Pending')" class="btn-filter" id="filter-Pending"
                                    style="border-color:#fbbf24;color:#d97706;">
                                ⏳ Pending
                            </button>
                            <button onclick="filterMarker('Diproses')" class="btn-filter" id="filter-Diproses"
                                    style="border-color:#3b82f6;color:#2563eb;">
                                ⚙️ Diproses
                            </button>
                            <button onclick="filterMarker('Selesai')" class="btn-filter" id="filter-Selesai"
                                    style="border-color:#10b981;color:#059669;">
                                ✅ Selesai
                            </button>
                            <button onclick="filterMarker('Ditolak')" class="btn-filter" id="filter-Ditolak"
                                    style="border-color:#ef4444;color:#dc2626;">
                                ❌ Ditolak
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Peta Utama -->
            <div class="card-modern">
                <div class="card-body-modern p-0" style="overflow:hidden;border-radius:var(--radius-xl);">
                    <div id="mainMap" style="height:550px;"></div>
                </div>
            </div>

            <!-- Info Jika Tidak Ada GPS -->
            <?php if (count($markers) === 0): ?>
            <div class="card-modern mt-3">
                <div class="card-body-modern" style="text-align:center;padding:2rem;color:var(--text-muted);">
                    <i class="bi bi-geo-alt-fill" style="font-size:2.5rem;display:block;margin-bottom:.75rem;color:var(--border-color);"></i>
                    <div style="font-weight:700;margin-bottom:.4rem;">Belum ada laporan dengan data GPS</div>
                    <div style="font-size:.83rem;">Laporan yang menyertakan koordinat GPS akan muncul di peta ini.</div>
                </div>
            </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<?php
$extraScript = '
<script>
// ============================================
// DATA MARKERS DARI PHP
// ============================================
const markerData = ' . $markersJson . ';

// Warna marker per status
const statusColor = {
    "Pending":  "#fbbf24",
    "Diproses": "#3b82f6",
    "Selesai":  "#10b981",
    "Ditolak":  "#ef4444"
};

// ============================================
// INISIALISASI MAP
// ============================================
const map = L.map("mainMap", {
    center: markerData.length > 0
        ? [markerData[0].lat, markerData[0].lng]
        : [-6.9175, 107.6191],  // Default: Bandung
    zoom: 13
});

L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    attribution: "© <a href=\"https://openstreetmap.org\">OpenStreetMap</a> contributors",
    maxZoom: 19
}).addTo(map);

// ============================================
// BUAT MARKER
// ============================================
let allMarkers = [];
let markerGroup = L.featureGroup().addTo(map);

function createIcon(status) {
    const color = statusColor[status] || "#6b7280";
    return L.divIcon({
        className: "",
        html: `<div style="
            width:32px;height:32px;border-radius:50% 50% 50% 0;
            background:${color};transform:rotate(-45deg);
            border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);
        "></div>`,
        iconSize: [32, 32],
        iconAnchor: [16, 32],
        popupAnchor: [0, -32]
    });
}

markerData.forEach(d => {
    const marker = L.marker([d.lat, d.lng], {icon: createIcon(d.status)});

    const fotoHtml = d.foto
        ? `<img src="${d.foto}" style="width:100%;height:100px;object-fit:cover;border-radius:6px;margin-bottom:.5rem;" onerror="this.style.display=\'none\'">`
        : "";

    const popupContent = `
        <div style="min-width:220px;font-family:sans-serif;">
            ${fotoHtml}
            <div style="font-weight:700;font-size:.9rem;color:#1e293b;margin-bottom:.3rem;">${d.kategori}</div>
            <div style="font-size:.78rem;color:#64748b;margin-bottom:.3rem;">${d.deskripsi}</div>
            <div style="font-size:.75rem;color:#94a3b8;margin-bottom:.4rem;">
                📍 ${d.alamat || d.lat + ", " + d.lng}
            </div>
            <div style="display:flex;align-items:center;justify-content:space-between;">
                <span style="background:${statusColor[d.status]};color:#fff;padding:.2rem .55rem;
                             border-radius:20px;font-size:.72rem;font-weight:600;">
                    ${d.status}
                </span>
                <a href="${d.url}" style="font-size:.75rem;color:#2563eb;font-weight:600;text-decoration:none;">
                    Lihat Detail →
                </a>
            </div>
            <div style="font-size:.72rem;color:#94a3b8;margin-top:.3rem;">
                Oleh: ${d.nama_user} · ${d.tanggal}
            </div>
        </div>
    `;
    marker.bindPopup(popupContent, {maxWidth: 280});
    marker.data = d;
    allMarkers.push(marker);
    markerGroup.addLayer(marker);
});

// Fit bounds jika ada marker
if (allMarkers.length > 0) {
    map.fitBounds(markerGroup.getBounds().pad(0.1));
}

// ============================================
// FILTER MARKER
// ============================================
function filterMarker(status) {
    // Update tombol aktif
    document.querySelectorAll(".btn-filter").forEach(b => b.classList.remove("active"));
    document.getElementById("filter-" + status)?.classList.add("active");

    markerGroup.clearLayers();
    allMarkers.forEach(m => {
        if (status === "semua" || m.data.status === status) {
            markerGroup.addLayer(m);
        }
    });

    if (markerGroup.getLayers().length > 0) {
        map.fitBounds(markerGroup.getBounds().pad(0.1));
    }
}
</script>

<style>
.btn-filter {
    padding: .35rem .85rem;
    font-size: .8rem;
    font-weight: 600;
    border-radius: 20px;
    border: 1.5px solid var(--border-color);
    background: var(--bg-card);
    color: var(--text-secondary);
    cursor: pointer;
    transition: all .2s;
}
.btn-filter:hover, .btn-filter.active {
    background: var(--primary);
    border-color: var(--primary);
    color: #fff;
}
</style>
';
include '../layouts/footer.php';
?>