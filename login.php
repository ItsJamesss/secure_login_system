<?php
require_once 'config.php';
require_once 'includes/security.php';
if (current_user()) redirect_dashboard();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $check = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE (email = ? OR ip_address = ?) AND attempted_at > (NOW() - INTERVAL 15 MINUTE)");
    $check->execute([$email, $ip]);
    if ((int)$check->fetchColumn() >= 8) {
        $error = 'Too many attempts. Please wait 15 minutes before trying again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, full_name, email, password_hash, role, status FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && $user['status'] === 'active' && password_verify($password, $user['password_hash'])) {
            $pdo->prepare('DELETE FROM login_attempts WHERE email = ? OR ip_address = ?')->execute([$email, $ip]);
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role']
            ];
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            redirect_dashboard();
        }
        $pdo->prepare('INSERT INTO login_attempts (email, ip_address) VALUES (?, ?)')->execute([$email, $ip]);
        $error = 'Invalid email or password.';
    }
}
$pageTitle = 'Sign in';
require 'includes/header.php';
?>
<section class="card">
<h1>Welcome back</h1><p class="muted">Sign in to continue to your account.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" autocomplete="on">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" autocomplete="username" required></div>
<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
<button class="btn full" type="submit">Sign in</button>
</form>
<div class="links">New here? <a href="register.php">Create a resident account</a></div>
</section>
<?php require 'includes/footer.php'; ?>
