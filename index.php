<?php
require_once 'config/database.php';

$page_title = "Sistem Pemantauan SPP Siswa";

// Selected class filter (default: 'all')
$kelas_id = isset($_GET['kelas_id']) ? $_GET['kelas_id'] : 'all';
$status_filter = isset($_GET['status']) ? $_GET['status'] : 'all';

// Fetch all classes for filter dropdown
$stmt_kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
$list_kelas = $stmt_kelas->fetchAll();

// Build query based on selected filter
$query = "SELECT spp.*, s.nama_siswa, s.alamat, k.nama_kelas 
          FROM siswa_spp spp 
          JOIN siswa s ON spp.siswa_id = s.id 
          JOIN kelas k ON s.kelas_id = k.id";

if ($kelas_id !== 'all' && is_numeric($kelas_id)) {
    $query .= " WHERE k.id = :kelas_id";
}

$query .= " ORDER BY s.nama_siswa ASC";

$stmt = $pdo->prepare($query);
if ($kelas_id !== 'all' && is_numeric($kelas_id)) {
    $stmt->execute(['kelas_id' => $kelas_id]);
} else {
    $stmt->execute();
}
$list_spp = $stmt->fetchAll();

// Calculate Summary Statistics
$total_siswa = count($list_spp);
$total_lunas = 0;
$total_belum = 0;

foreach ($list_spp as $row) {
    if ($row['status'] === 'Lunas') {
        $total_lunas++;
    } else {
        $total_belum++;
    }
}

// Fetch per-class aggregated data for interactive Bar Chart
$stmt_chart_kelas = $pdo->query("
    SELECT 
        k.nama_kelas,
        SUM(CASE WHEN spp.status = 'Lunas' THEN 1 ELSE 0 END) AS total_lunas,
        SUM(CASE WHEN spp.status = 'Belum Bayar' THEN 1 ELSE 0 END) AS total_belum
    FROM kelas k
    LEFT JOIN siswa s ON k.id = s.kelas_id
    LEFT JOIN siswa_spp spp ON s.id = spp.siswa_id
    GROUP BY k.id, k.nama_kelas
    ORDER BY k.nama_kelas ASC
");
$chart_kelas_raw = $stmt_chart_kelas->fetchAll();

$chart_kelas_labels = [];
$chart_kelas_lunas = [];
$chart_kelas_belum = [];

foreach ($chart_kelas_raw as $c_row) {
    $chart_kelas_labels[] = $c_row['nama_kelas'];
    $chart_kelas_lunas[] = (int)$c_row['total_lunas'];
    $chart_kelas_belum[] = (int)$c_row['total_belum'];
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<!-- Main Content Area -->
<main class="main-content animate-fade-in">
    
    <!-- Top Header -->
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" id="sidebarToggleBtn">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="page-title">
                <h2 class="gradient-text">Sistem Pemantauan SPP Siswa</h2>
                <p>Klik kartu statistik di bawah untuk memfilter siapa saja yang Lunas atau Belum Bayar</p>
            </div>
        </div>

        <!-- Real-time Indonesian Date & Clock Widget -->
        <div class="datetime-widget">
            <span id="realtime-date">📅 Rabu, 12 Agustus 2026</span>
            <span class="time-badge" id="realtime-clock">17:04:18 WIB</span>
        </div>
    </div>

    <!-- Alert Flash Notification -->
    <?php if (isset($_GET['status_updated']) && $_GET['status_updated'] == 1): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg mb-4" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border-left: 4px solid #10b981 !important; border-radius: 12px;" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> Status pembayaran siswa berhasil diperbarui dan dicatat dalam riwayat!
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Clickable Summary Stat Cards for Instant Status Filtering -->
    <div class="row g-4 mb-4 animate-slide-up">
        <!-- Total Siswa Card -->
        <div class="col-12 col-md-4">
            <div class="stat-card total clickable active-filter" data-status-filter="all" title="Klik untuk menampilkan SEMUA siswa">
                <div class="stat-header">
                    <span class="stat-title">Total Siswa</span>
                    <div class="stat-icon total">
                        <i class="fa-solid fa-users"></i>
                    </div>
                </div>
                <div class="stat-value"><?php echo $total_siswa; ?></div>
                <div class="stat-subtext">
                    <i class="fa-solid fa-hand-pointer text-indigo"></i> Klik untuk tampilkan semua
                </div>
            </div>
        </div>

        <!-- Jumlah Siswa Lunas Card -->
        <div class="col-12 col-md-4">
            <div class="stat-card lunas clickable" data-status-filter="Lunas" title="Klik untuk menampilkan hanya siswa yang SUDAH LUNAS">
                <div class="stat-header">
                    <span class="stat-title">Siswa Lunas</span>
                    <div class="stat-icon lunas">
                        <i class="fa-solid fa-circle-check"></i>
                    </div>
                </div>
                <div class="stat-value text-success"><?php echo $total_lunas; ?></div>
                <div class="stat-subtext text-success">
                    <i class="fa-solid fa-filter me-1"></i> Klik untuk filter Lunas (<?php echo ($total_siswa > 0) ? round(($total_lunas / $total_siswa) * 100, 1) : 0; ?>%)
                </div>
            </div>
        </div>

        <!-- Jumlah Siswa Belum Bayar Card -->
        <div class="col-12 col-md-4">
            <div class="stat-card belum clickable" data-status-filter="Belum Bayar" title="Klik untuk menampilkan hanya siswa yang BELUM BAYAR">
                <div class="stat-header">
                    <span class="stat-title">Belum Bayar</span>
                    <div class="stat-icon belum">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                </div>
                <div class="stat-value text-danger"><?php echo $total_belum; ?></div>
                <div class="stat-subtext text-danger">
                    <i class="fa-solid fa-filter me-1"></i> Klik untuk filter Belum Bayar (<?php echo ($total_siswa > 0) ? round(($total_belum / $total_siswa) * 100, 1) : 0; ?>%)
                </div>
            </div>
        </div>
    </div>

    <!-- Interactive Visual Analytics Charts Section (StartBootstrap Style) -->
    <div class="row g-4 mb-4 animate-slide-up">
        <!-- Donut Chart Card: Payment Status Ratio -->
        <div class="col-12 col-lg-5">
            <div class="chart-card">
                <div class="chart-card-header d-flex align-items-center justify-content-between">
                    <h5 class="chart-card-title">
                        <i class="fa-solid fa-chart-pie text-indigo me-2"></i>Persentase Pembayaran SPP
                    </h5>
                    <span class="chart-badge">
                        <i class="fa-solid fa-chart-donut me-1"></i>Distribusi
                    </span>
                </div>
                <div class="chart-card-body">
                    <div class="chart-canvas-wrapper">
                        <canvas id="statusDonutChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bar Chart Card: Per-Class Comparison -->
        <div class="col-12 col-lg-7">
            <div class="chart-card">
                <div class="chart-card-header d-flex align-items-center justify-content-between">
                    <h5 class="chart-card-title">
                        <i class="fa-solid fa-chart-column text-indigo me-2"></i>Status Pembayaran Per Kelas
                    </h5>
                    <span class="chart-badge">
                        <i class="fa-solid fa-layer-group me-1"></i>Perbandingan Kelas
                    </span>
                </div>
                <div class="chart-card-body">
                    <div class="chart-canvas-wrapper">
                        <canvas id="kelasBarChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search Controls with Quick Status Tabs -->
    <div class="filter-card animate-slide-up">
        <form method="GET" action="index.php" id="filterForm" class="row g-3 align-items-center">
            <div class="col-12 col-md-4">
                <label for="filterKelasSelect" class="form-label text-muted small fw-bold mb-1">
                    <i class="fa-solid fa-filter me-1"></i> Filter Kelas:
                </label>
                <select name="kelas_id" id="filterKelasSelect" class="form-select custom-select-dark" onchange="this.form.submit()">
                    <option value="all" <?php echo ($kelas_id === 'all') ? 'selected' : ''; ?>>-- Tampilkan Semua Kelas --</option>
                    <?php foreach ($list_kelas as $k): ?>
                        <option value="<?php echo $k['id']; ?>" <?php echo ($kelas_id == $k['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($k['nama_kelas']) . ' (' . htmlspecialchars($k['tingkat']) . ')'; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label text-muted small fw-bold mb-1">
                    <i class="fa-solid fa-tags me-1"></i> Filter Status:
                </label>
                <div class="status-pill-group">
                    <button type="button" class="status-pill-btn active" data-status-filter="all">
                        Semua (<?php echo $total_siswa; ?>)
                    </button>
                    <button type="button" class="status-pill-btn lunas" data-status-filter="Lunas">
                        <span class="pulse-dot success" style="width:7px; height:7px;"></span> Lunas (<?php echo $total_lunas; ?>)
                    </button>
                    <button type="button" class="status-pill-btn belum" data-status-filter="Belum Bayar">
                        <span class="pulse-dot danger" style="width:7px; height:7px;"></span> Belum (<?php echo $total_belum; ?>)
                    </button>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <label for="tableSearchInput" class="form-label text-muted small fw-bold mb-1">
                    <i class="fa-solid fa-magnifying-glass me-1"></i> Cari Nama Siswa:
                </label>
                <div class="search-input-wrapper">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" id="tableSearchInput" class="form-control custom-search-input" placeholder="Ketik nama atau alamat siswa...">
                </div>
            </div>
        </form>
    </div>

    <!-- Interactive Monitoring Table -->
    <div class="table-card animate-slide-up">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 60px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Kelas</th>
                        <th>Bulan</th>
                        <th class="text-center">Status Pembayaran</th>
                        <th class="text-center">Waktu Pelunasan</th>
                        <th class="text-center" style="width: 150px;">Akses Cepat</th>
                    </tr>
                </thead>
                <tbody id="monitoringTableBody">
                    <?php if (count($list_spp) > 0): ?>
                        <?php $no = 1; foreach ($list_spp as $row): ?>
                            <tr data-status="<?php echo $row['status']; ?>">
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar-sm bg-secondary bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center text-indigo" style="width: 34px; height: 34px; font-weight: 700;">
                                            <i class="fa-solid fa-child text-indigo"></i>
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-theme-primary"><?php echo htmlspecialchars($row['nama_siswa']); ?></div>
                                            <div class="small text-muted"><i class="fa-solid fa-location-dot me-1 text-indigo"></i><?php echo htmlspecialchars($row['alamat']); ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-secondary rounded-pill px-3 py-2">
                                        <?php echo htmlspecialchars($row['nama_kelas']); ?>
                                    </span>
                                </td>
                                <td class="fw-semibold text-secondary">
                                    <?php echo htmlspecialchars($row['bulan']); ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($row['status'] === 'Lunas'): ?>
                                        <span class="badge-status lunas">
                                            <span class="pulse-dot success"></span>
                                            Lunas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge-status belum">
                                            <span class="pulse-dot danger"></span>
                                            Belum Bayar
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center font-monospace small">
                                    <?php if ($row['status'] === 'Lunas'): ?>
                                        <span class="text-emerald fw-semibold">
                                            <i class="fa-solid fa-calendar-check me-1"></i>
                                            <?php echo format_waktu_pelunasan($row['waktu_bayar']); ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-action-update" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalUpdateStatus"
                                            data-id="<?php echo $row['id']; ?>"
                                            data-nama="<?php echo htmlspecialchars($row['nama_siswa']); ?>"
                                            data-kelas="<?php echo htmlspecialchars($row['nama_kelas']); ?>"
                                            data-status="<?php echo $row['status']; ?>"
                                            data-catatan="<?php echo htmlspecialchars($row['catatan'] ?? ''); ?>">
                                        <i class="fa-solid fa-pen-to-square"></i> Ubah Status
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="fa-solid fa-folder-open fa-3x mb-3 text-secondary opacity-50"></i>
                                <p class="mb-0">Tidak ada data siswa ditemukan untuk kelas ini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</main>

<!-- Modal Pop-up Interaktif untuk Update Status (Admin Action) -->
<div class="modal fade" id="modalUpdateStatus" tabindex="-1" aria-labelledby="modalUpdateStatusLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark">
            <form method="POST" action="update_status.php">
                <div class="modal-header modal-header-dark">
                    <h5 class="modal-title" id="modalUpdateStatusLabel">
                        <i class="fa-solid fa-pen-to-square text-indigo me-2"></i> Update Status SPP
                    </h5>
                    <button type="button" class="btn-close-white-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body modal-body-dark">
                    <input type="hidden" name="spp_id" id="modal_spp_id">
                    <input type="hidden" name="kelas_id_return" value="<?php echo htmlspecialchars($kelas_id); ?>">

                    <!-- Detail Info Siswa -->
                    <div class="p-3 mb-3 rounded-3" style="background-color: var(--bg-main); border: 1px solid var(--border-color);">
                        <div class="row">
                            <div class="col-6">
                                <div class="small text-muted">Nama Siswa:</div>
                                <div class="fw-bold text-theme-primary" id="modal_nama_siswa">-</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Kelas:</div>
                                <div class="fw-bold text-indigo" id="modal_nama_kelas">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Pilihan Status -->
                    <div class="mb-3">
                        <label for="modal_status" class="form-label fw-semibold text-secondary">
                            Status Pembayaran SPP:
                        </label>
                        <select name="status" id="modal_status" class="form-select custom-select-dark" required>
                            <option value="Belum Bayar">🔴 Belum Bayar</option>
                            <option value="Lunas">🟢 Lunas</option>
                        </select>
                        <div class="form-text text-muted small mt-1">
                            <i class="fa-solid fa-info-circle me-1"></i> Memilih status <strong>Lunas</strong> akan mencatat waktu pelunasan secara otomatis via <code>NOW()</code>.
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="mb-3">
                        <label for="modal_catatan" class="form-label fw-semibold text-secondary">
                            Catatan Tambahan (Opsional):
                        </label>
                        <textarea name="catatan" id="modal_catatan" rows="3" class="form-control custom-select-dark" placeholder="Contoh: Pembayaran tunai via Wali Kelas, atau Transfer Bank BCA..."></textarea>
                    </div>
                </div>

                <div class="modal-footer modal-footer-dark">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script to pass PHP Aggregated Data to JS Charts -->
<script>
    window.sppChartData = {
        totalLunas: <?php echo (int)$total_lunas; ?>,
        totalBelum: <?php echo (int)$total_belum; ?>,
        kelasLabels: <?php echo json_encode($chart_kelas_labels); ?>,
        kelasLunas: <?php echo json_encode($chart_kelas_lunas); ?>,
        kelasBelum: <?php echo json_encode($chart_kelas_belum); ?>
    };
</script>

<?php include 'includes/footer.php'; ?>

