<?php
require_once __DIR__ . '/../includes/auth.php';
$err = null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) $err = 'Session expired, try again.';
    else {
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass  = $_POST['password'] ?? '';
        $stmt = db()->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pass, $u['password'])) {
            $_SESSION['user_id'] = (int)$u['id'];
            header('Location: ' . BASE_URL . ($u['role']==='admin' ? '/admin/index.php' : '/user/trips.php'));
            exit;
        }
        $err = 'Invalid email or password.';
    }
}
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="tg-auth">
  <h3 class="fw-bold mb-1">Welcome back</h3>
  <p class="text-muted">Login to view your saved trips.</p>
  <?php if ($err): ?><div class="alert alert-danger small"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div>
    <button class="btn btn-primary w-100">Login</button>
  </form>
  <p class="text-center small text-muted mt-3">New here? <a href="<?= BASE_URL ?>/user/register.php">Create an account</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
