<?php
require_once 'config/database.php';

$page_title = "Kelola Siswa - Data Master";

$msg_success = "";
$msg_error = "";

// Handle Form Submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
        $nama_siswa = trim($_POST['nama_siswa']);
        $alamat = trim($_POST['alamat']);
        $kelas_id = intval($_POST['kelas_id']);
        $jenis_kelamin = trim($_POST['jenis_kelamin']);
        $nama_ortu = trim($_POST['nama_ortu']);
        $no_hp = trim($_POST['no_hp']);

        if (!empty($nama_siswa) && !empty($alamat) && $kelas_id > 0) {
            try {
                // Insert Siswa
                $stmt = $pdo->prepare("
                    INSERT INTO siswa (nama_siswa, alamat, kelas_id, jenis_kelamin, nama_ortu, no_hp) 
                    VALUES (:nama_siswa, :alamat, :kelas_id, :jenis_kelamin, :nama_ortu, :no_hp)
                ");
                $stmt->execute([
                    'nama_siswa' => $nama_siswa,
                    'alamat' => $alamat,
                    'kelas_id' => $kelas_id,
                    'jenis_kelamin' => $jenis_kelamin,
                    'nama_ortu' => $nama_ortu,
                    'no_hp' => $no_hp
                ]);
                $siswa_id = $pdo->lastInsertId();

                // Automatically seed initial SPP record for August 2026
                $stmt_spp = $pdo->prepare("
                    INSERT INTO siswa_spp (siswa_id, bulan, nominal, status) 
                    VALUES (:siswa_id, 'Agustus 2026', 250000.00, 'Belum Bayar')
                ");
                $stmt_spp->execute(['siswa_id' => $siswa_id]);

                $msg_success = "Data siswa baru berhasil ditambahkan!";
            } catch (PDOException $e) {
                $msg_error = "Gagal menambahkan siswa: " . $e->getMessage();
            }
        } else {
            $msg_error = "Harap lengkapi bidang yang wajib diisi!";
        }
    } elseif ($_POST['action'] === 'delete') {
        $id = intval($_POST['id']);
        if ($id > 0) {
            try {
                $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = :id");
                $stmt->execute(['id' => $id]);
                $msg_success = "Data siswa berhasil dihapus!";
            } catch (PDOException $e) {
                $msg_error = "Gagal menghapus siswa: " . $e->getMessage();
            }
        }
    }
}

// Fetch all students with class names
$stmt_siswa = $pdo->query("
    SELECT s.*, k.nama_kelas 
    FROM siswa s 
    JOIN kelas k ON s.kelas_id = k.id 
    ORDER BY s.nama_siswa ASC
");
$list_siswa = $stmt_siswa->fetchAll();

// Fetch classes for modal select
$stmt_kelas = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas ASC");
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
                <h2 class="gradient-text">Kelola Data Siswa</h2>
                <p>Data induk siswa PAUD & TK Ceria</p>
            </div>
        </div>

        <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
            <i class="fa-solid fa-user-plus me-1"></i> Tambah Siswa Baru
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

    <div class="table-card animate-slide-up">
        <div class="table-responsive">
            <table class="table table-custom align-middle">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Nama Siswa</th>
                        <th>Alamat Siswa</th>
                        <th>Kelas</th>
                        <th class="text-center">L/P</th>
                        <th>Nama Orang Tua</th>
                        <th>No. WhatsApp/HP</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($list_siswa) > 0): ?>
                        <?php $no = 1; foreach ($list_siswa as $s): ?>
                            <tr>
                                <td class="text-center fw-bold text-muted"><?php echo $no++; ?></td>
                                <td class="fw-bold text-theme-primary"><?php echo htmlspecialchars($s['nama_siswa']); ?></td>
                                <td class="text-secondary small">
                                    <i class="fa-solid fa-location-dot me-1 text-indigo"></i>
                                    <?php echo htmlspecialchars($s['alamat']); ?>
                                </td>
                                <td>
                                    <span class="badge bg-dark border border-secondary text-secondary rounded-pill px-3 py-1">
                                        <?php echo htmlspecialchars($s['nama_kelas']); ?>
                                    </span>
                                </td>
                                <td class="text-center fw-bold text-muted"><?php echo $s['jenis_kelamin']; ?></td>
                                <td class="text-secondary"><?php echo htmlspecialchars($s['nama_ortu']); ?></td>
                                <td class="font-monospace text-emerald">
                                    <i class="fa-brands fa-whatsapp me-1"></i> <?php echo htmlspecialchars($s['no_hp']); ?>
                                </td>
                                <td class="text-center">
                                    <form method="POST" action="siswa.php" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data siswa ini?')">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="id" value="<?php echo $s['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-3" title="Hapus Siswa">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">Belum ada data siswa.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>

<!-- Modal Tambah Siswa -->
<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-content-dark">
            <form method="POST" action="siswa.php">
                <input type="hidden" name="action" value="add">
                <div class="modal-header modal-header-dark">
                    <h5 class="modal-title">
                        <i class="fa-solid fa-user-plus text-indigo me-2"></i> Tambah Data Siswa Baru
                    </h5>
                    <button type="button" class="btn-close-white-custom" data-bs-dismiss="modal" aria-label="Close">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div class="modal-body modal-body-dark">
                    <div class="mb-3">
                        <label for="nama_siswa" class="form-label text-secondary fw-semibold">Nama Lengkap Siswa:</label>
                        <input type="text" name="nama_siswa" id="nama_siswa" class="form-control custom-select-dark" placeholder="Contoh: Ahmad Zakaria" required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label text-secondary fw-semibold">Alamat Siswa:</label>
                        <textarea name="alamat" id="alamat" rows="2" class="form-control custom-select-dark" placeholder="Contoh: Jl. Merdeka No. 12, Kebayoran" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="kelas_id" class="form-label text-secondary fw-semibold">Pilih Kelas:</label>
                        <select name="kelas_id" id="kelas_id" class="form-select custom-select-dark" required>
                            <option value="">-- Pilih Kelas --</option>
                            <?php foreach ($list_kelas as $k): ?>
                                <option value="<?php echo $k['id']; ?>"><?php echo htmlspecialchars($k['nama_kelas']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold d-block">Jenis Kelamin:</label>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_l" value="L" checked>
                            <label class="form-check-label text-theme-primary" for="jk_l">Laki-laki (L)</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_p" value="P">
                            <label class="form-check-label text-theme-primary" for="jk_p">Perempuan (P)</label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_ortu" class="form-label text-secondary fw-semibold">Nama Orang Tua / Wali:</label>
                        <input type="text" name="nama_ortu" id="nama_ortu" class="form-control custom-select-dark" placeholder="Contoh: Bpk. Ridwan" required>
                    </div>

                    <div class="mb-3">
                        <label for="no_hp" class="form-label text-secondary fw-semibold">No. WhatsApp / HP Ortu:</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control custom-select-dark" placeholder="Contoh: 08123456789" required>
                    </div>
                </div>
                <div class="modal-footer modal-footer-dark">
                    <button type="button" class="btn btn-outline-secondary rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary-custom">Simpan Data Siswa</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
