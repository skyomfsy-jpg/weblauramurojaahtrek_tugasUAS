<?php
require_once 'config.php';
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $nama = trim($_POST['nama'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || $username === '' || strlen($password) < 6) {
        $error = 'Lengkapi semua kolom. Kata sandi minimal 6 karakter.';
    } else {
        $check = $db->prepare("SELECT id FROM users WHERE username = ?");
        $check->execute([$username]);
        if ($check->fetch()) {
            $error = 'Username sudah digunakan. Silakan pilih username lain.';
        } else {
            $stmt = $db->prepare("INSERT INTO users (nama, username, password) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $username, password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Akun berhasil dibuat. Silakan masuk.');
            redirect('login.php');
        }
    }
}
$pageTitle = 'Buat akun';
require 'includes/header.php';
?>
<div class="auth-shell">
    <div class="auth-aside"><span class="eyebrow">MULAI DARI LANGKAH KECIL</span><h2>Setiap ayat yang diulang adalah kemajuan.</h2><p>Bangun kebiasaan mencatat agar perjalanan hafalanmu lebih terarah.</p></div>
    <div class="auth-panel"><h1>Buat akun</h1><p class="muted mb-4">Daftar untuk mulai mengelola targetmu.</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label class="form-label">Nama lengkap</label><input class="form-control mb-3" name="nama" required value="<?= e($_POST['nama'] ?? '') ?>">
            <label class="form-label">Username</label><input class="form-control mb-3" name="username" required value="<?= e($_POST['username'] ?? '') ?>">
            <label class="form-label">Kata sandi</label><input class="form-control mb-4" type="password" name="password" minlength="6" required>
            <button class="btn btn-dark-green w-100">Daftar sekarang</button>
        </form>
        <p class="small text-center mt-4 mb-0">Sudah punya akun? <a href="login.php">Masuk</a></p>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
