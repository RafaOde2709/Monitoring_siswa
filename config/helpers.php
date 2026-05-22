<?php
/**
 * SAMS - Helper Functions
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('BASE_URL', '/Challange-siswa-rafa');
define('BASE_PATH', dirname(__DIR__));

/**
 * Flash message system
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function getFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Format date to Indonesian
 */
function formatTanggal($date, $withDay = true) {
    if (!$date) return '-';
    $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulan = ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
              'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    
    $timestamp = strtotime($date);
    $d = date('j', $timestamp);
    $m = (int)date('n', $timestamp);
    $y = date('Y', $timestamp);
    $w = (int)date('w', $timestamp);
    
    if ($withDay) {
        return $hari[$w] . ', ' . $d . ' ' . $bulan[$m] . ' ' . $y;
    }
    return $d . ' ' . $bulan[$m] . ' ' . $y;
}

/**
 * Handle file upload
 */
function uploadFile($file, $destination, $allowedTypes = ['application/pdf'], $maxSize = 10485760) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'Gagal mengupload file.'];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'message' => 'Ukuran file melebihi batas maksimum (' . ($maxSize / 1048576) . 'MB).'];
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        return ['success' => false, 'message' => 'Tipe file tidak diizinkan. Hanya: ' . implode(', ', $allowedTypes)];
    }

    $uploadDir = BASE_PATH . '/' . $destination;
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = date('Ymd_His') . '_' . uniqid() . '.' . $ext;
    $filepath = $uploadDir . '/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $filepath)) {
        return [
            'success' => true,
            'filename' => $filename,
            'path' => $destination . '/' . $filename,
            'original_name' => $file['name']
        ];
    }

    return ['success' => false, 'message' => 'Gagal menyimpan file.'];
}

/**
 * Delete uploaded file
 */
function deleteFile($path) {
    $fullPath = BASE_PATH . '/' . $path;
    if (file_exists($fullPath)) {
        return unlink($fullPath);
    }
    return false;
}

/**
 * Simple pagination
 */
function paginate($totalRows, $perPage = 10, $currentPage = 1) {
    $totalPages = ceil($totalRows / $perPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $perPage;

    return [
        'total_rows' => $totalRows,
        'per_page' => $perPage,
        'current_page' => $currentPage,
        'total_pages' => $totalPages,
        'offset' => $offset
    ];
}

/**
 * Render pagination HTML
 */
function renderPagination($pagination, $baseUrl) {
    if ($pagination['total_pages'] <= 1) return '';
    
    $html = '<div class="pagination">';
    
    if ($pagination['current_page'] > 1) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($pagination['current_page'] - 1) . '" class="page-btn"><i class="fas fa-chevron-left"></i></a>';
    }
    
    for ($i = 1; $i <= $pagination['total_pages']; $i++) {
        $active = $i === $pagination['current_page'] ? ' active' : '';
        $html .= '<a href="' . $baseUrl . '?page=' . $i . '" class="page-btn' . $active . '">' . $i . '</a>';
    }
    
    if ($pagination['current_page'] < $pagination['total_pages']) {
        $html .= '<a href="' . $baseUrl . '?page=' . ($pagination['current_page'] + 1) . '" class="page-btn"><i class="fas fa-chevron-right"></i></a>';
    }
    
    $html .= '</div>';
    return $html;
}

/**
 * Sanitize input
 */
function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

/**
 * Get setting value
 */
function getSetting($key) {
    $db = getDB();
    $stmt = $db->prepare("SELECT value FROM settings WHERE key_name = ?");
    $stmt->execute([$key]);
    $row = $stmt->fetch();
    return $row ? $row['value'] : null;
}

/**
 * Get Binjas predikat from value
 */
function getBinjasPredikat($jenis_latihan, $nilai) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM binjas_standar WHERE jenis_latihan = ?");
    $stmt->execute([$jenis_latihan]);
    $standar = $stmt->fetch();
    
    if (!$standar) return ['predikat' => '-', 'color' => '#6b7280'];
    
    // For time-based exercises (lower is better): Lari, Shuttle Run, Sprint
    $lowerIsBetter = in_array($jenis_latihan, ['Lari 2.4 KM', 'Shuttle Run', 'Lari Sprint 100M']);
    
    if ($lowerIsBetter) {
        if ($nilai <= $standar['nilai_sangat_baik']) return ['predikat' => 'Sangat Baik', 'color' => '#10b981'];
        if ($nilai <= $standar['nilai_baik']) return ['predikat' => 'Baik', 'color' => '#3b82f6'];
        if ($nilai <= $standar['nilai_cukup']) return ['predikat' => 'Cukup', 'color' => '#f59e0b'];
        return ['predikat' => 'Kurang', 'color' => '#ef4444'];
    } else {
        if ($nilai >= $standar['nilai_sangat_baik']) return ['predikat' => 'Sangat Baik', 'color' => '#10b981'];
        if ($nilai >= $standar['nilai_baik']) return ['predikat' => 'Baik', 'color' => '#3b82f6'];
        if ($nilai >= $standar['nilai_cukup']) return ['predikat' => 'Cukup', 'color' => '#f59e0b'];
        return ['predikat' => 'Kurang', 'color' => '#ef4444'];
    }
}

/**
 * Get status badge HTML
 */
function statusBadge($status) {
    $badges = [
        'layak' => '<span class="badge badge-success">Layak</span>',
        'tidak_layak' => '<span class="badge badge-danger">Tidak Layak</span>',
        'butuh_perbaikan' => '<span class="badge badge-warning">Butuh Perbaikan</span>',
        'hadir' => '<span class="badge badge-success">Hadir</span>',
        'izin' => '<span class="badge badge-info">Izin</span>',
        'sakit' => '<span class="badge badge-warning">Sakit</span>',
        'alpha' => '<span class="badge badge-danger">Alpha</span>',
        'pra' => '<span class="badge badge-info">Pra-Operasional</span>',
        'aktif' => '<span class="badge badge-primary">Operasional</span>',
        'pasca' => '<span class="badge badge-warning">Pasca-Operasional</span>',
        'selesai' => '<span class="badge badge-success">Selesai</span>',
        'aktif_siswa' => '<span class="badge badge-success">Aktif</span>',
        'nonaktif' => '<span class="badge badge-danger">Nonaktif</span>',
        'tersedia' => '<span class="badge badge-success">Tersedia</span>',
        'tidak_tersedia' => '<span class="badge badge-danger">Tidak Tersedia</span>',
    ];
    return $badges[$status] ?? '<span class="badge">' . ucfirst(str_replace('_', ' ', $status)) . '</span>';
}
