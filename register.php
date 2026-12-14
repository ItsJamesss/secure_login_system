<?php
require_once 'config.php';
require_once 'includes/security.php';
if (current_user()) redirect_dashboard();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if (mb_strlen($name) < 2 || mb_strlen($name) > 120) $error = 'Enter a name between 2 and 120 characters.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) $error = 'Enter a valid email address.';
    elseif (strlen($password) < 12) $error = 'Use a password with at least 12 characters.';
    elseif (!preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) $error = 'Password must contain at least one letter and one number.';
    else {
        try {
            $stmt = $pdo->prepare('INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, "resident")');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT)]);
            $success = 'Account created. You can now sign in.';
        } catch (PDOException $e) {
            $error = $e->getCode() === '23000' ? 'That email address is already registered.' : 'Unable to create account. Please try again.';
        }
    }
}
$pageTitle = 'Create account';
require 'includes/header.php';
?>
<section class="card">
<h1>Create account</h1><p class="muted">Register for a resident account.</p>
<?php if ($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
<?php if (!empty($success)): ?><div class="alert success"><?= e($success) ?></div><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<div class="field"><label for="full_name">Full name</label><input id="full_name" name="full_name" maxlength="120" autocomplete="name" required></div>
<div class="field"><label for="email">Email address</label><input id="email" name="email" type="email" maxlength="190" autocomplete="email" required></div>
<div class="field"><label for="password">Password</label><input id="password" name="password" type="password" minlength="12" autocomplete="new-password" required><small class="muted">At least 12 characters, including a letter and a number.</small></div>
<button class="btn full" type="submit">Create account</button>
</form>
<div class="links">Already registered? <a href="login.php">Sign in</a></div>
</section>
<?php require 'includes/footer.php'; ?>
