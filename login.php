<?php
require_once 'config.php';
require_once 'includes/functions.php';
if (!empty($_SESSION['user_id'])) redirect('dashboard.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $db->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        redirect('dashboard.php');
    }
    $error = 'Username atau kata sandi tidak sesuai.';
}
$pageTitle = 'Masuk';
require 'includes/header.php';
?>
<div class="auth-shell">
    <div class="auth-aside"><span class="eyebrow">ASSALAMUALAIKUM</span><h2>Selamat datang kembali.</h2><p>Lanjutkan catatan kecilmu hari ini. Konsistensi dibangun dari kebiasaan yang sederhana.</p></div>
    <div class="auth-panel"><h1>Masuk</h1><p class="muted mb-4">Gunakan akun MurojaahTrack milikmu.</p>
        <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <label class="form-label">Username</label><input class="form-control mb-3" name="username" required autofocus>
            <label class="form-label">Kata sandi</label><input class="form-control mb-4" type="password" name="password" required>
            <button class="btn btn-dark-green w-100">Masuk ke akun</button>
        </form>
        <p class="small text-center mt-4 mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>
<?php require 'includes/footer.php'; ?>
