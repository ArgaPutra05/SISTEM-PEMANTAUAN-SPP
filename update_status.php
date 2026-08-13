<?php
/**
 * Backend action to update SPP status and write audit log
 * Sistem Pemantauan SPP Siswa PAUD Ceria
 */

require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $spp_id = isset($_POST['spp_id']) ? intval($_POST['spp_id']) : 0;
    $status_baru = isset($_POST['status']) ? trim($_POST['status']) : 'Belum Bayar';
    $catatan = isset($_POST['catatan']) ? trim($_POST['catatan']) : '';
    $kelas_id_return = isset($_POST['kelas_id_return']) ? $_POST['kelas_id_return'] : 'all';

    if ($spp_id > 0) {
        try {
            // Fetch current data for audit log
            $stmt_fetch = $pdo->prepare("
                SELECT spp.*, s.nama_siswa 
                FROM siswa_spp spp 
                JOIN siswa s ON spp.siswa_id = s.id 
                WHERE spp.id = :id
            ");
            $stmt_fetch->execute(['id' => $spp_id]);
            $current_data = $stmt_fetch->fetch();

            if ($current_data) {
                $status_lama = $current_data['status'];
                $nama_siswa = $current_data['nama_siswa'];

                // Update query logic
                if ($status_baru === 'Lunas') {
                    $stmt_update = $pdo->prepare("
                        UPDATE siswa_spp 
                        SET status = 'Lunas', 
                            waktu_bayar = NOW(), 
                            catatan = :catatan 
                        WHERE id = :id
                    ");
                    $stmt_update->execute([
                        'catatan' => $catatan,
                        'id' => $spp_id
                    ]);
                } else {
                    $stmt_update = $pdo->prepare("
                        UPDATE siswa_spp 
                        SET status = 'Belum Bayar', 
                            waktu_bayar = NULL, 
                            catatan = :catatan 
                        WHERE id = :id
                    ");
                    $stmt_update->execute([
                        'catatan' => $catatan,
                        'id' => $spp_id
                    ]);
                }

                // Insert into audit trail log
                $stmt_log = $pdo->prepare("
                    INSERT INTO pembayaran_log (siswa_spp_id, nama_siswa, status_lama, status_baru, catatan, waktu_log) 
                    VALUES (:spp_id, :nama_siswa, :status_lama, :status_baru, :catatan, NOW())
                ");
                $stmt_log->execute([
                    'spp_id' => $spp_id,
                    'nama_siswa' => $nama_siswa,
                    'status_lama' => $status_lama,
                    'status_baru' => $status_baru,
                    'catatan' => $catatan
                ]);
            }
        } catch (PDOException $e) {
            die("Gagal memperbarui status: " . $e->getMessage());
        }
    }

    // Redirect back to index with status alert
    header("Location: index.php?kelas_id=" . urlencode($kelas_id_return) . "&status_updated=1");
    exit;
} else {
    header("Location: index.php");
    exit;
}
?>
