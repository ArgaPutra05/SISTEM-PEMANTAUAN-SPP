<?php
require_once 'config/database.php';

$page_title = "Kelola Kelas - Data Master";

// Handle Form Submission (Add Class)
$msg_success = "";
$msg_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $nama_kelas = trim($_POST['nama_kelas']);
        $tingkat = trim($_POST['tingkat']);
        $wali_kelas = trim($_POST['wali_kelas']);

        if (!empty($nama_kelas) && !empty($wali_kelas)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO kelas (nama_kelas, tingkat, wali_kelas) VALUES (:nama_kelas, :tingkat, :wali_kelas)");
                $stmt->execute([
                    'nama_kelas' => $nama_kelas,
                    'tingkat' => $tingkat,
                    'wali_kelas' => $wali_kelas
                ]);
                $msg_success = "Kelas baru berhasil ditambahkan!";
            } catch (PDOException $e) {
                $msg_error = "Gagal menambahkan kelas: " . $e->getMessage();
            }
        } else {
            $msg_error = "Harap isi semua bidang form kelas!";
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        if ($id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM kelas WHERE id = :id");
                $stmt->execute(['id' => $id]);
                $msg_success = "Kelas berhasil dihapus!";
            } catch (PDOException $e) {
                $msg_error = "Gagal menghapus kelas: " . $e->getMessage();
            }
        }
    }
}

// Fetch all classes with student counts
$stmt_kelas = $pdo->query("
    SELECT k.*, COUNT(s.id) as total_siswa 
    FROM kelas k 
    LEFT JOIN siswa s ON k.id = s.kelas_id 
    GROUP BY k.id 
    ORDER BY k.nama_kelas ASC
");
$list_kelas = $stmt_kelas->fetchAll();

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
                <h2 class="gradient-text">Kelola Data Kelas</h2>
                <p>Kelola kelas dan wali kelas PAUD & TK Ceria</p>
            </div>
        </div>

        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
            <i class="fa-solid fa-plus me-1"></i> Tambah Kelas Baru
        </button>
    </div>

    <?php if (!empty($msg_success)): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-lg mb-4" style="background-color: rgba(16, 185, 129, 0.2); color: #34d399; border-left: 4px solid #10b981 !important; border-radius: 12px;" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i> <?php echo htmlspecialchars($msg_success); ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($msg_error)): ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-lg mb-4" style="background-color: rgba(239, 68, 68, 0.2); color: #f87171; border-left: 4px solid #ef4444 !important; border-radius: 12px;" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i> <?php echo htmlspecialchars($msg_error); ?>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4 animate-slide-up">
        <?php foreach ($list_kelas as $k): ?>
            <div class="col-12 col-md-6 col-lg-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="badge bg-indigo bg-opacity-25 text-indigo border border-indigo rounded-pill px-3 py-1 fw-bold">
                            <?php echo htmlspecialchars($k['tingkat']); ?>
                        </span>
                        <form method="POST" action="kelas.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini beserta siswa di dalamnya?')">
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="id" value="<?php echo $k['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-link text-muted hover-danger p-0" title="Hapus Kelas">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </form>
                    </div>

                    <h4 class="fw-bold text-theme-primary mb-1"><?php echo htmlspecialchars($k['nama_kelas']); ?></h4>
                    <p class="text-muted small mb-3">
                        <i class="fa-solid fa-user-tie me-1 text-indigo"></i> <?php echo htmlspecialchars($k['wali_kelas']); ?>
                    </p>

                    <div class="pt-2 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between">
                        <span class="small text-muted">Jumlah Siswa:</span>
                        <span class="fw-bold text-emerald fs-5"><?php echo $k['total_siswa']; ?> Siswa</span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</main>

<!-- Modal Tambah Kelas -->
<div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark">
            <form method="POST" action="kelas.php">
                <input type="hidden" name="action" value="add">
                <div class="modal-header modal-header-dark">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-school text-indigo me-2"></i> Tambah Kelas Baru
                    </h5>
                    <button type="button" class="btn-close-white-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body modal-body-dark">
                    <div class="mb-3">
                        <label for="nama_kelas" class="form-label text-secondary fw-semibold">Nama Kelas:</label>
                        <input type="text" name="nama_kelas" id="nama_kelas" class="form-control custom-select-dark" placeholder="Contoh: Abu Bakar Ash-Shiddiq" required>
                    </div>

                    <div class="mb-3">
                        <label for="tingkat" class="form-label text-secondary fw-semibold">Tingkat Program:</label>
                        <select name="tingkat" id="tingkat" class="form-select custom-select-dark" required>
                            <option value="PAUD A">PAUD A</option>
                            <option value="PAUD B">PAUD B</option>
                            <option value="TK-A">TK-A</option>
                            <option value="TK-B">TK-B</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="wali_kelas" class="form-label text-secondary fw-semibold">Nama Wali Kelas:</label>
                        <input type="text" name="wali_kelas" id="wali_kelas" class="form-control custom-select-dark" placeholder="Contoh: Ustadzah Zainab, S.Pd" required>
                    </div>
                </div>
                <div class="modal-footer modal-footer-dark">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
