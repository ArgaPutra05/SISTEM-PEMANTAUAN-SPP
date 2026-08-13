<?php
require_once 'config/database.php';

$page_title = "Riwayat Pembayaran - Audit Log";

// Fetch log history
$stmt_log = $pdo->query("
    SELECT * 
    FROM pembayaran_log 
    ORDER BY waktu_log DESC
");
$logs = $stmt_log->fetchAll();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<main class="main-content animate-fade-in">
    <div class="top-header">
        <div class="d-flex align-items-center gap-3">
            <button class="sidebar-toggle-btn" id="sidebarToggleBtn">
                <i class="fa-solid fa-bars"></i>
            </button>
            <div class="page-title">
                <h2 class="gradient-text">Riwayat Audit Log Pembayaran</h2>
                <p>Catatan histori perubahan status pembayaran SPP siswa</p>
            </div>
        </div>
    </div>

    <div class="table-card animate-slide-up">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Waktu Log</th>
                        <th>Nama Siswa</th>
                        <th class="text-center">Status Lama</th>
                        <th class="text-center">Status Baru</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php $no = 1; foreach ($logs as $log): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td class="font-monospace text-emerald small">
                                    <i class="fa-regular fa-clock me-1"></i>
                                    <?php echo format_waktu_pelunasan($log['waktu_log']); ?>
                                </td>
                                <td class="fw-bold text-theme-primary"><?php echo htmlspecialchars($log['nama_siswa']); ?></td>
                                <td class="text-center">
                                    <?php if ($log['status_lama'] === 'Lunas'): ?>
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success rounded-pill px-3 py-1">Lunas</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger rounded-pill px-3 py-1">Belum Bayar</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($log['status_baru'] === 'Lunas'): ?>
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
                                <td class="text-secondary small">
                                    <?php echo !empty($log['catatan']) ? htmlspecialchars($log['catatan']) : '<em class="text-muted">Tidak ada catatan</em>'; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada riwayat aktivitas pembayaran recorded.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
