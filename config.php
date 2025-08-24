<?php
// ====== Konfigurasi Database ======
define('DB_HOST', 'localhost'); // ganti dengan host InfinityFree
define('DB_USER', 'root');      // ganti
define('DB_PASS', '');          // ganti
define('DB_NAME', 'desa_admin');// ganti
define('BASE_URL', '/');        // sesuaikan bila di subfolder

// Koneksi
$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die('Gagal konek MySQL: ' . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CSRF token sederhana
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function csrf_field() {
    $t = htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8');
    echo '<input type="hidden" name="csrf_token" value="'.$t.'">';
}
function check_csrf() {
    if (($_POST['csrf_token'] ?? '') !== ($_SESSION['csrf_token'] ?? '')) {
        die('CSRF token invalid.');
    }
}

function is_logged_in() {
    return !empty($_SESSION['user_id']);
}
function require_login() {
    if (!is_logged_in()) {
        header('Location: index.php');
        exit;
    }
}
function current_user_role() {
    return $_SESSION['role'] ?? 'guest';
}
function require_admin() {
    if (current_user_role() !== 'admin') {
        http_response_code(403);
        die('Forbidden');
    }
}
?>
