<?php
/**
 * Helper keamanan bersama: sesi, role, CSRF, sanitasi output, notifikasi, dan validasi upload foto.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function requireLogin(string $redirectUrl = '../../login/halaman_login.php'): void
{
    if (!isset($_SESSION['id_user']) || empty($_SESSION['level'])) {
        header('Location: ' . $redirectUrl);
        exit();
    }
}

function requireRole(array $allowedLevels, string $redirectUrl = '../../login/halaman_login.php'): void
{
    requireLogin($redirectUrl);
    if (!in_array($_SESSION['level'], $allowedLevels, true)) {
        http_response_code(403);
        die('Akses ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}

function requirePost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        die('Metode tidak diizinkan. Gunakan POST.');
    }
}

function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

function verifyCsrf(): void
{
    $token = $_POST['csrf_token'] ?? '';
    if (empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], (string) $token)) {
        http_response_code(403);
        die('Token CSRF tidak valid. Silakan muat ulang halaman dan coba lagi.');
    }
}

function getUserInfo(mysqli $konek, int $idUser): ?array
{
    $stmt = $konek->prepare('SELECT id, nama, level, id_lokasi, peran_approval FROM user WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $idUser);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return $res ?: null;
}

function getUserPeranApproval(mysqli $konek, int $idUser): ?string
{
    $info = getUserInfo($konek, $idUser);
    return $info['peran_approval'] ?? null;
}

/**
 * Mengirim notifikasi ke tabel notifikasi menggunakan prepared statement.
 * Kegagalan notifikasi tidak menghentikan proses utama.
 */
function kirimNotifikasi(mysqli $konek, int $userId, string $pesan): bool
{
    try {
        $stmt = $konek->prepare('INSERT INTO notifikasi (user_id, pesan, is_read) VALUES (?, ?, 0)');
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('is', $userId, $pesan);
        return $stmt->execute();
    } catch (Throwable $e) {
        return false;
    }
}

/**
 * Menghasilkan reminder H-7, H-1, dan terlambat untuk jadwal maintenance aktif
 * saat dashboard dibuka, dengan deduplikasi lewat tabel reminder_log.
 */
function prosesReminderMaintenance(mysqli $konek, int $userId): void
{
    try {
        $sql = "
            SELECT j.id, j.nama_kegiatan, j.tanggal_berikutnya,
                   DATEDIFF(j.tanggal_berikutnya, CURDATE()) AS sisa_hari,
                   b.no_register, i.nama_inventaris
            FROM jadwal_maintenance j
            JOIN barang b ON j.id_barang = b.id
            JOIN inventaris i ON b.id_inventaris = i.id
            WHERE j.aktif = 1
              AND b.deleted_at IS NULL
              AND b.status_barang != 'Dimusnahkan'
              AND DATEDIFF(j.tanggal_berikutnya, CURDATE()) <= 7
        ";
        $res = $konek->query($sql);
        if (!$res) {
            return;
        }

        $stmtLog = $konek->prepare("INSERT IGNORE INTO reminder_log (id_jadwal, tanggal_jadwal, jenis, user_id) VALUES (?, ?, ?, ?)");
        if (!$stmtLog) {
            return;
        }

        while ($row = $res->fetch_assoc()) {
            $sisa = (int) $row['sisa_hari'];
            if ($sisa <= 0) {
                $jenis = 'terlambat';
                $label = $sisa === 0 ? 'jatuh tempo hari ini' : 'terlambat ' . abs($sisa) . ' hari';
            } elseif ($sisa === 1) {
                $jenis = 'h1';
                $label = 'H-1 (besok)';
            } else {
                $jenis = 'h7';
                $label = "H-$sisa";
            }

            $idJadwal = (int) $row['id'];
            $tglJadwal = $row['tanggal_berikutnya'];
            $stmtLog->bind_param('issi', $idJadwal, $tglJadwal, $jenis, $userId);
            $stmtLog->execute();

            if ($stmtLog->affected_rows === 1) {
                $pesan = "Reminder Maintenance ($label): {$row['nama_kegiatan']} untuk {$row['nama_inventaris']} (Reg {$row['no_register']}) jadwal {$tglJadwal}.";
                kirimNotifikasi($konek, $userId, $pesan);
            }
        }
    } catch (Throwable $e) {
        // Jangan gagalkan render dashboard jika reminder error
    }
}

/**
 * Validasi dan simpan upload foto (JPG/PNG, cek MIME via finfo, maks 2 MB, nama acak).
 * Mengembalikan array ['ok' => bool, 'path' => string|null, 'error' => string|null].
 */
function uploadFotoAman(array $file, string $targetDir, string $relativePrefix): array
{
    if (!isset($file['error']) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'path' => null, 'error' => 'Gagal mengunggah file foto.'];
    }

    $maxBytes = defined('MAX_FOTO_BYTES') ? MAX_FOTO_BYTES : (2 * 1024 * 1024);
    if ($file['size'] <= 0 || $file['size'] > $maxBytes) {
        return ['ok' => false, 'path' => null, 'error' => 'Ukuran foto maksimal 2 MB.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['ok' => false, 'path' => null, 'error' => 'Format foto harus JPG atau PNG.'];
    }

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'path' => null, 'error' => 'Gagal membuat direktori penyimpanan foto.'];
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedMimes[$mime];
    $destPath = rtrim($targetDir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'path' => null, 'error' => 'Gagal menyimpan file foto ke server.'];
    }

    return ['ok' => true, 'path' => rtrim($relativePrefix, '/') . '/' . $filename, 'error' => null];
}

/**
 * Memformat tanggal YYYY-MM-DD (atau datetime) ke format Indonesia: 22 Desember 2026.
 */
function tglIndo(?string $tanggal): string
{
    if ($tanggal === null || trim($tanggal) === '') {
        return '-';
    }
    $datePart = substr(trim($tanggal), 0, 10);
    $dt = DateTime::createFromFormat('Y-m-d', $datePart);
    if (!$dt || $dt->format('Y-m-d') !== $datePart) {
        return (string) $tanggal;
    }
    $bulan = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];
    return $dt->format('j') . ' ' . $bulan[(int) $dt->format('n')] . ' ' . $dt->format('Y');
}

/**
 * Memvalidasi format tanggal tepat Y-m-d.
 */
function validasiTanggalYmd(string $tanggal): bool
{
    if ($tanggal === '') {
        return false;
    }
    $dt = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $dt !== false && $dt->format('Y-m-d') === $tanggal;
}

/**
 * Memvalidasi rentang tanggal ($dari dan $sampai).
 * Mengembalikan pesan error string jika tidak valid, atau null jika valid.
 */
function validasiRentangTanggal(string $dari, string $sampai, bool $wajib = true): ?string
{
    $dari = trim($dari);
    $sampai = trim($sampai);

    if ($dari === '' && $sampai === '') {
        return $wajib ? 'Periode tanggal mulai dan tanggal akhir wajib diisi.' : null;
    }
    if ($dari === '' || $sampai === '') {
        return 'Tanggal mulai dan tanggal akhir harus diisi keduanya.';
    }
    if (!validasiTanggalYmd($dari) || !validasiTanggalYmd($sampai)) {
        return 'Format tanggal tidak valid. Gunakan format YYYY-MM-DD.';
    }
    if ($dari > $sampai) {
        return 'Tanggal mulai tidak boleh lebih besar daripada tanggal akhir.';
    }
    return null;
}
