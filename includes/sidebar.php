<?php
// Determine active page for navigation highlight
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!-- Fixed Sidebar Navigation -->
<aside class="sidebar">
    <!-- Sidebar Header & School Brand -->
    <div class="sidebar-header">
        <a href="index.php" class="sidebar-brand">
            <div class="sidebar-brand-icon">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <div class="sidebar-brand-text">
                <h5 class="gradient-text">PAUD CERIA</h5>
                <span>Monitoring SPP</span>
            </div>
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="sidebar-menu">
        <div class="menu-label">Main Menu</div>
        
        <a href="index.php" class="nav-link-custom <?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-chart-pie"></i>
            <span>Dashboard & Monitoring</span>
        </a>

        <div class="menu-label">Data Master</div>

        <a href="kelas.php" class="nav-link-custom <?php echo ($current_page == 'kelas.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-school"></i>
            <span>Kelola Kelas</span>
        </a>

        <a href="siswa.php" class="nav-link-custom <?php echo ($current_page == 'siswa.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-child-reaching"></i>
            <span>Kelola Siswa</span>
        </a>

        <div class="menu-label">Transaksi & Log</div>

        <a href="riwayat.php" class="nav-link-custom <?php echo ($current_page == 'riwayat.php') ? 'active' : ''; ?>">
            <i class="fa-solid fa-receipt"></i>
            <span>Riwayat Pembayaran</span>
        </a>
    </div>

    <!-- Sidebar Footer: Admin Profile & Mode Toggle Button -->
    <div class="sidebar-footer">
        <div class="admin-profile-card">
            <div class="admin-info">
                <div class="admin-avatar">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <div class="admin-details">
                    <h6>Administrator</h6>
                    <span>Admin Keuangan</span>
                </div>
            </div>
            
            <div class="d-flex align-items-center gap-1">
                <!-- Theme Switcher Button -->
                <button class="btn-theme-toggle" id="themeToggleBtn" title="Ganti Mode Terang / Gelap">
                    <i class="fa-solid fa-moon" id="themeToggleIcon"></i>
                </button>
                
                <!-- Logout Button -->
                <button class="btn-theme-toggle text-danger" title="Logout" onclick="alert('Anda telah keluar dari Sistem Pemantauan SPP.')">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </button>
            </div>
        </div>
    </div>
</aside>
