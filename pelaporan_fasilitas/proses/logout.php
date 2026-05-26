<?php
// ============================================
// FILE: proses/logout.php
// FUNGSI: Menghancurkan session & logout
// ============================================
session_start();
session_unset();
session_destroy();

// Redirect ke halaman login
header('Location: ../login.php');
exit();