<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../includes/functions.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $identity = trim($_POST['identity'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $conn->prepare('SELECT id, username, email, password, nama_lengkap FROM users WHERE username = ? OR email = ? LIMIT 1');
    $stmt->bind_param('ss', $identity, $identity);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int)$user['id'];
        $_SESSION['admin_name'] = $user['nama_lengkap'];
        header('Location: products.php'); exit;
    }
    $error = 'Username/email atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Admin Login | C-Lovers</title><link rel="stylesheet" href="../assets/css/style.css"><style>.admin-box{max-width:430px;margin:5rem auto;padding:2rem;border:1px solid #999}.admin-box input{width:100%;padding:.8rem;margin:.3rem 0 1rem}.admin-box label{font-weight:700}.error{color:#a00d25}</style></head><body><main class="wrap admin-box"><h1>Admin Login</h1><p class="note">Converse Store Management</p><?php if($error): ?><p class="error"><?= e($error) ?></p><?php endif; ?><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><label>Username atau email</label><input name="identity" required autocomplete="username"><label>Password</label><input type="password" name="password" required autocomplete="current-password"><button class="btn" type="submit">Login</button></form></main></body></html>
