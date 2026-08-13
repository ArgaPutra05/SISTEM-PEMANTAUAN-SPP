<?php
/**
 * Configuration & Database Connection Handler
 * Sistem Pemantauan SPP Siswa PAUD Ceria
 */

// Helper function to load .env file if present
$env_path = __DIR__ . '/../.env';
if (file_exists($env_path)) {
    $lines = file($env_path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

$host    = getenv('DB_HOST') !== false ? getenv('DB_HOST') : 'localhost';
$user    = getenv('DB_USER') !== false ? getenv('DB_USER') : 'root';
$pass    = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$dbname  = getenv('DB_NAME') !== false ? getenv('DB_NAME') : 'spp_paud';
$charset = getenv('DB_CHARSET') !== false ? getenv('DB_CHARSET') : 'utf8mb4';

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
    PDO::MYSQL_ATTR_MULTI_STATEMENTS => true,
];

try {
    // Attempt connection directly to database
    $dsn = "mysql:host=$host;dbname=$dbname;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass, $options);

    // Auto-check if 'kelas' table exists, if missing auto-run database.sql
    auto_migrate_if_needed($pdo);

} catch (PDOException $e) {
    // If database doesn't exist yet, try connecting without dbname and auto-create
    try {
        $dsn_nohost = "mysql:host=$host;charset=$charset";
        $pdo = new PDO($dsn_nohost, $user, $pass, $options);
        
        // Create database if missing
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
        $pdo->exec("USE `$dbname`;");
        
        // Run database migration
        auto_migrate_if_needed($pdo);
        
    } catch (PDOException $ex) {
        die("<div style='background:#0f172a; color:#f87171; font-family:sans-serif; padding:30px; border-radius:12px; margin:40px auto; max-width:600px; border:1px solid #ef4444; box-shadow: 0 10px 30px rgba(0,0,0,0.5);'>
            <h2 style='margin-top:0; color:#ef4444;'>❌ Database Connection Error</h2>
            <p>Gagal terhubung ke MySQL database: <strong>" . htmlspecialchars($ex->getMessage()) . "</strong></p>
            <p>Silakan pastikan service MySQL di XAMPP Control Panel sudah <strong>STARTED</strong>.</p>
        </div>");
    }
}

/**
 * Auto Migration Function: Runs database.sql if tables are missing
 */
function auto_migrate_if_needed($pdo) {
    try {
        $check = $pdo->query("SHOW TABLES LIKE 'kelas'")->fetch();
        if (!$check) {
            $sql_file = __DIR__ . '/../database.sql';
            if (file_exists($sql_file)) {
                $sql = file_get_contents($sql_file);
                $pdo->exec($sql);
            }
        }
    } catch (Exception $ex) {
        // Silent fail if check fails
    }
}

/**
 * Helper: Format MySQL Datetime to Indonesian DD/MM/YYYY - HH:mm WIB
 */
function format_waktu_pelunasan($datetime_str) {
    if (empty($datetime_str) || $datetime_str === '0000-00-00 00:00:00') {
        return '-';
    }
    $timestamp = strtotime($datetime_str);
    if (!$timestamp) return '-';
    return date('d/m/Y - H:i', $timestamp) . ' WIB';
}

/**
 * Helper: Format Currency to Indonesian Rupiah
 */
function format_rupiah($angka) {
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

/**
 * Helper: Format Full Date to Indonesian
 */
function format_tanggal_indo($date_str) {
    if (empty($date_str)) return '-';
    $hari_array = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu');
    $bulan_array = array(
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    );
    
    $timestamp = strtotime($date_str);
    $hari = $hari_array[date('w', $timestamp)];
    $tgl = date('j', $timestamp);
    $bln = $bulan_array[date('n', $timestamp)];
    $thn = date('Y', $timestamp);
    
    return "$hari, $tgl $bln $thn";
}
?>
