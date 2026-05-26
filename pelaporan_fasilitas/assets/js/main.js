// ============================================
// FILE: assets/js/main.js
// FUNGSI: Dark mode, sidebar toggle, utilities
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ============================================
    // DARK MODE
    // ============================================
    const themeKey = 'fasilitasTheme';
    const html = document.documentElement;

    function applyTheme(theme) {
        html.setAttribute('data-theme', theme);
        const icon = document.getElementById('darkModeIcon');
        if (icon) {
            icon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
        }
        // Update Chart.js warna teks jika ada
        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = theme === 'dark' ? '#94a3b8' : '#64748b';
            Chart.defaults.borderColor = theme === 'dark' ? '#334155' : '#e2e8f0';
        }
    }

    // Load tema tersimpan
    const savedTheme = localStorage.getItem(themeKey) || 'light';
    applyTheme(savedTheme);

    // Toggle dark mode
    const darkBtn = document.getElementById('darkModeToggle');
    if (darkBtn) {
        darkBtn.addEventListener('click', function () {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            localStorage.setItem(themeKey, next);
            applyTheme(next);
        });
    }

    // ============================================
    // SIDEBAR TOGGLE (MOBILE)
    // ============================================
    const sidebarToggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function openSidebar() {
        sidebar?.classList.add('open');
        overlay?.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    function closeSidebar() {
        sidebar?.classList.remove('open');
        overlay?.classList.remove('show');
        document.body.style.overflow = '';
    }

    sidebarToggleBtn?.addEventListener('click', openSidebar);
    overlay?.addEventListener('click', closeSidebar);

    // Tutup sidebar saat resize ke desktop
    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) closeSidebar();
    });

    // ============================================
    // ACTIVE NAV LINK
    // ============================================
    const currentPath = window.location.pathname;
    document.querySelectorAll('.sidebar-nav .nav-link').forEach(link => {
        if (link.getAttribute('href') && currentPath.includes(link.getAttribute('href'))) {
            link.classList.add('active');
        }
    });

    // ============================================
    // AUTO-DISMISS ALERT
    // ============================================
    setTimeout(() => {
        document.querySelectorAll('.alert-auto-dismiss').forEach(el => {
            el.style.transition = 'opacity .5s';
            el.style.opacity = '0';
            setTimeout(() => el.remove(), 500);
        });
    }, 4000);
});

// ============================================
// GPS GEOLOCATION
// ============================================
function getGPSLocation(latInput, lngInput, alamatInput, mapInstance, marker) {
    const btn = document.getElementById('btnGetLocation');
    if (btn) {
        btn.innerHTML = '<i class="bi bi-arrow-repeat spin"></i> Mengambil lokasi...';
        btn.disabled = true;
    }

    if (!navigator.geolocation) {
        Swal.fire('Gagal', 'Browser tidak mendukung GPS!', 'error');
        return;
    }

    navigator.geolocation.getCurrentPosition(
        async function (position) {
            const lat = position.coords.latitude;
            const lng = position.coords.longitude;

            document.getElementById(latInput).value = lat;
            document.getElementById(lngInput).value = lng;

            // Update peta
            if (mapInstance && marker) {
                mapInstance.setView([lat, lng], 16);
                marker.setLatLng([lat, lng]);
            }

            // Reverse geocoding dengan Nominatim (gratis)
            try {
                const res = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?lat=${lat}&lon=${lng}&format=json`
                );
                const data = await res.json();
                if (alamatInput && data.display_name) {
                    document.getElementById(alamatInput).value = data.display_name;
                }
            } catch (e) {
                console.log('Geocoding gagal:', e);
            }

            if (btn) {
                btn.innerHTML = '<i class="bi bi-check-circle-fill"></i> Lokasi Terdeteksi';
                btn.style.background = 'linear-gradient(135deg,#059669,#10b981)';
            }
        },
        function (err) {
            Swal.fire('Gagal', 'Tidak dapat mengambil lokasi GPS. Pastikan izin lokasi diaktifkan.', 'error');
            if (btn) {
                btn.innerHTML = '<i class="bi bi-geo-alt-fill"></i> Ambil Lokasi GPS';
                btn.disabled = false;
            }
        },
        { enableHighAccuracy: true, timeout: 15000 }
    );
}

// ============================================
// UPLOAD FOTO PREVIEW
// ============================================
function initUploadPreview(inputId, previewId, areaId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    const area = document.getElementById(areaId);

    if (!input) return;

    input.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            // Validasi tipe file
            const allowed = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowed.includes(file.type)) {
                Swal.fire('Format Salah', 'Hanya file gambar (JPG, PNG, GIF, WEBP) yang diizinkan!', 'warning');
                this.value = '';
                return;
            }
            // Validasi ukuran (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                Swal.fire('File Terlalu Besar', 'Ukuran file maksimal 5MB!', 'warning');
                this.value = '';
                return;
            }
            const reader = new FileReader();
            reader.onload = function (e) {
                if (preview) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                if (area) area.style.borderColor = 'var(--primary)';
            };
            reader.readAsDataURL(file);
        }
    });

    // Drag & drop
    area?.addEventListener('dragover', e => { e.preventDefault(); area.classList.add('dragover'); });
    area?.addEventListener('dragleave', () => area.classList.remove('dragover'));
    area?.addEventListener('drop', e => {
        e.preventDefault();
        area.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            input.files = e.dataTransfer.files;
            input.dispatchEvent(new Event('change'));
        }
    });
    area?.addEventListener('click', () => input.click());
}

// ============================================
// CONFIRM DELETE
// ============================================
function confirmDelete(url, item) {
    Swal.fire({
        title: 'Hapus Data?',
        text: `Data "${item}" akan dihapus permanen!`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal',
        borderRadius: '12px',
    }).then(result => {
        if (result.isConfirmed) {
            window.location.href = url;
        }
    });
}

// Spinner CSS (dipakai saat GPS loading)
const spinStyle = document.createElement('style');
spinStyle.textContent = `
  .spin { animation: spin .8s linear infinite; display: inline-block; }
  @keyframes spin { to { transform: rotate(360deg); } }
`;
document.head.appendChild(spinStyle);