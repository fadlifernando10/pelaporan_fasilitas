</div><!-- end page-content -->
</div><!-- end main-content -->

<!-- ============================================
     FOOTER
     ============================================ -->
<footer style="
    background: var(--bg-card);
    border-top: 1px solid var(--border-color);
    padding: 1rem 1.5rem;
    text-align: center;
    font-size: .78rem;
    color: var(--text-muted);
    margin-left: var(--sidebar-width);
    transition: margin .3s;
" id="mainFooter">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
        <div>
            🏗️ <strong style="color:var(--text-primary)">LaporFasilitas</strong>
            &copy; <?= date('Y') ?> — Sistem Pelaporan Fasilitas Umum
        </div>
        <div style="display:flex;gap:1rem;align-items:center;">
            <a href="#" style="color:var(--text-muted);transition:color .2s;" onmouseover="this.style.color='#1d9bf0'" onmouseout="this.style.color='var(--text-muted)'">
                <i class="bi bi-twitter-x"></i>
            </a>
            <a href="#" style="color:var(--text-muted);transition:color .2s;" onmouseover="this.style.color='#0a66c2'" onmouseout="this.style.color='var(--text-muted)'">
                <i class="bi bi-linkedin"></i>
            </a>
            <a href="#" style="color:var(--text-muted);transition:color .2s;" onmouseover="this.style.color='#e1306c'" onmouseout="this.style.color='var(--text-muted)'">
                <i class="bi bi-instagram"></i>
            </a>
            <span>v1.0.0</span>
        </div>
    </div>
</footer>

</div><!-- end layout-wrapper -->

<!-- ============================================
     JAVASCRIPT LIBRARIES
     ============================================ -->
<!-- jQuery (dibutuhkan DataTables) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<!-- Leaflet.js -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<!-- Custom JS -->
<script src="<?= BASE_URL ?>assets/js/main.js"></script>

<!-- Responsive footer margin -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    function updateFooterMargin() {
        const footer = document.getElementById('mainFooter');
        if (footer) {
            footer.style.marginLeft = window.innerWidth < 992 ? '0' : 'var(--sidebar-width)';
        }
    }
    updateFooterMargin();
    window.addEventListener('resize', updateFooterMargin);
});
</script>

<?php if (isset($extraScript)) echo $extraScript; ?>

</body>
</html>