<?php
require_once __DIR__ . '/../includes/auth.php';
$err = null;
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (!csrf_check($_POST['csrf'] ?? '')) $err = 'Session expired, try again.';
    else {
        $name  = trim($_POST['name'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $pass  = $_POST['password'] ?? '';
        if (strlen($name)<2 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($pass)<6) {
            $err = 'Please enter a valid name, email and password (min 6 chars).';
        } else {
            try {
                $stmt = db()->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
                $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
                $_SESSION['user_id'] = (int)db()->lastInsertId();
                header('Location: ' . BASE_URL . '/user/trips.php'); exit;
            } catch (PDOException $e) {
                $err = ($e->errorInfo[1]??0) === 1062 ? 'Email already registered.' : 'Could not register.';
            }
        }
    }
}
$pageTitle = 'Sign up';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="tg-auth">
  <h3 class="fw-bold mb-1">Create your account</h3>
  <p class="text-muted">Save trips, regenerate plans, export PDFs.</p>
  <?php if ($err): ?><div class="alert alert-danger small"><?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
    <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div>
    <div class="mb-3"><label class="form-label">Password</label><input type="password" class="form-control" name="password" minlength="6" required></div>
    <button class="btn btn-primary w-100">Sign up</button>
  </form>
  <p class="text-center small text-muted mt-3">Already have an account? <a href="<?= BASE_URL ?>/user/login.php">Login</a></p>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
