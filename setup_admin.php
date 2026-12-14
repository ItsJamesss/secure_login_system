<?php
require_once 'config.php';
require_once 'includes/security.php';
$count = (int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
$error = '';
if ($count > 0) {
    http_response_code(403);
    exit('Setup is locked because an account already exists. Delete setup_admin.php.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Enter a valid name and email.';
    elseif (strlen($password) < 12 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) $error = 'Password must be at least 12 characters and include a letter and number.';
    else {
        $stmt = $pdo->prepare('INSERT INTO users (full_name,email,password_hash,role) VALUES (?,?,?,"admin")');
        $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);
        exit('Administrator created. Delete setup_admin.php now, then sign in at login.php.');
    }
}
$pageTitle = 'Initial administrator setup';
require 'includes/header.php';
?>
<section class="card">
<h1>Initial administrator</h1><p class="muted">Create the first administrator account. This page locks after the first account is created.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label>Full name</label><input name="full_name" maxlength="120" required></div>
<div class="field"><label>Email</label><input name="email" type="email" maxlength="190" required></div>
<div class="field"><label>Password (12+ characters)</label><input name="password" type="password" minlength="12" required></div>
<button class="btn full">Create administrator</button>
</form></section>
<?php require 'includes/footer.php'; ?>
